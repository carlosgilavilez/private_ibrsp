import DOMPurify from 'dompurify';

const safeFrameDocument = `<!doctype html><html lang="pt-BR"><head><meta charset="utf-8">
<meta http-equiv="Content-Security-Policy" content="default-src 'none'; img-src data: blob:; style-src 'unsafe-inline'; font-src data: blob:; base-uri 'none'; form-action 'none'">
<style>html{background:#edf1e9;color:#263329}body{margin:0;padding:16px;font-family:Arial,sans-serif}*{box-sizing:border-box}#preview{margin:auto}svg{display:block;width:100%;height:auto}section.docx{width:100%!important;max-width:860px;padding:clamp(18px,4vw,48px)!important;margin:0 auto 18px!important}div.docx-wrapper{background:transparent;padding:0}img{max-width:100%}pre{white-space:pre-wrap;overflow-wrap:anywhere;font:15px/1.7 monospace;background:white;padding:20px;margin:0}a{color:inherit;text-decoration:none}</style></head><body><main id="preview"></main></body></html>`;

async function createFrame(container, title) {
    const frame = document.createElement('iframe');
    frame.className = 'file-preview office-frame'; frame.title = `Pré-visualização de ${title}`;
    frame.setAttribute('sandbox', 'allow-same-origin');
    const loaded = new Promise(resolve => frame.addEventListener('load', resolve, {once:true}));
    frame.srcdoc = safeFrameDocument; container.replaceChildren(frame); await loaded;
    return {doc:frame.contentDocument, body:frame.contentDocument.getElementById('preview')};
}

function toolbarButton(label, action) {
    const button = document.createElement('button');
    button.type = 'button'; button.className = 'btn'; button.textContent = label;
    button.addEventListener('click', action); return button;
}

async function renderPdf(root, bytes, doc, body) {
    const [pdfjs, worker] = await Promise.all([import('pdfjs-dist/build/pdf.mjs'), import('pdfjs-dist/build/pdf.worker.min.mjs?url')]);
    pdfjs.GlobalWorkerOptions.workerSrc = worker.default;
    const pdf = await pdfjs.getDocument({data:new Uint8Array(bytes), isEvalSupported:false, enableXfa:false, useSystemFonts:true}).promise;
    let current=1, zoom=1, version=0;
    const counter=document.createElement('span'); counter.className='help'; counter.setAttribute('aria-live','polite');
    const failed=()=>{root.querySelector('.preview-status').textContent='Não foi possível mostrar esta página. Tente novamente.';root.dataset.previewState='error';root.querySelector('.preview-retry').hidden=false;};
    const previous=toolbarButton('Página anterior',()=>{current--;draw().catch(failed);});
    const next=toolbarButton('Próxima página',()=>{current++;draw().catch(failed);});
    const smaller=toolbarButton('−',()=>{zoom=Math.max(1,zoom-.25);draw().catch(failed);});
    const larger=toolbarButton('+',()=>{zoom=Math.min(3,zoom+.25);draw().catch(failed);});
    smaller.setAttribute('aria-label','Diminuir página'); larger.setAttribute('aria-label','Ampliar página');
    root.querySelector('.preview-toolbar').replaceChildren(previous,counter,next,smaller,larger);
    const draw=async()=>{
        const drawVersion=++version;
        previous.disabled=next.disabled=smaller.disabled=larger.disabled=true;
        counter.textContent='Carregando página…';
        const page=await pdf.getPage(current);
        const original=page.getViewport({scale:1});
        const desiredWidth=Math.max(240,doc.documentElement.clientWidth-32)*zoom;
        const pixelRatio=Math.min(window.devicePixelRatio || 1,2);
        const viewport=page.getViewport({scale:desiredWidth/original.width});
        const canvas=document.createElement('canvas');
        canvas.width=Math.ceil(viewport.width*pixelRatio); canvas.height=Math.ceil(viewport.height*pixelRatio);
        canvas.style.width='100%'; canvas.style.height='auto'; canvas.setAttribute('role','img');
        canvas.setAttribute('aria-label',`Página ${current} de ${pdf.numPages}`);
        await page.render({canvasContext:canvas.getContext('2d'),viewport,transform:pixelRatio===1 ? null : [pixelRatio,0,0,pixelRatio,0,0]}).promise;
        if(drawVersion!==version) return;
        // Scriptless frames display canvas fallback content. Paint in the parent, then show a static image.
        const pageImage=doc.createElement('img');
        pageImage.src=canvas.toDataURL('image/png'); pageImage.alt=`Página ${current} de ${pdf.numPages}`;
        pageImage.style.width='100%'; pageImage.style.height='auto'; pageImage.style.display='block';
        body.style.width=`${zoom*100}%`; body.replaceChildren(pageImage);
        counter.textContent=`Página ${current} de ${pdf.numPages}`;
        previous.disabled=current===1; next.disabled=current===pdf.numPages; smaller.disabled=zoom<=1; larger.disabled=zoom>=3;
        page.cleanup();
    };
    await draw();
    let lastWidth=doc.documentElement.clientWidth;
    new ResizeObserver(()=>{const width=doc.documentElement.clientWidth;if(width!==lastWidth){lastWidth=width;draw().catch(failed);}}).observe(doc.documentElement);
}

async function renderOffice(root, bytes) {
    const {doc, body} = await createFrame(root.querySelector('.preview-content'), root.dataset.title);
    if (root.dataset.kind === 'pdf') {await renderPdf(root,bytes,doc,body);return;}
    if (root.dataset.kind === 'text') {
        const raw = new Uint8Array(bytes);
        const encoding = raw[0] === 255 && raw[1] === 254 ? 'utf-16le' : 'utf-8';
        const pre = doc.createElement('pre'); pre.textContent = new TextDecoder(encoding).decode(bytes); body.append(pre); return;
    }
    if (root.dataset.kind === 'docx') {
        const {renderAsync} = await import('docx-preview');
        // docx-preview clears its style container. Keep the frame policy and responsive styles in the head.
        const documentStyles = doc.createElement('div');
        documentStyles.hidden = true; doc.body.prepend(documentStyles);
        await renderAsync(bytes, body, documentStyles, {renderAltChunks:false, ignoreFonts:true, ignoreWidth:true, ignoreHeight:true, useBase64URL:true, breakPages:true, ignoreLastRenderedPageBreak:false});
        DOMPurify.sanitize(body, {IN_PLACE:true, FORBID_TAGS:['script','iframe','object','embed','form','input','button','link','base'], FORBID_ATTR:['href','xlink:href','srcset','action','formaction']});
        return;
    }
    const [{loadPresentation, getSlides}, {renderSlideToSvg}] = await Promise.all([import('@office-kit/pptx'), import('@office-kit/pptx-preview')]);
    const pres = await loadPresentation(new Uint8Array(bytes)); const slides = getSlides(pres);
    if (!slides.length) throw new Error('empty presentation');
    const ctx = document.createElement('canvas').getContext('2d');
    const measureText = (text, spec) => {
        ctx.font = `${spec.italic ? 'italic ' : ''}${spec.bold ? 'bold ' : ''}${spec.sizePx}px Arial`;
        const metrics = ctx.measureText(text);
        return {widthPx:metrics.width + Math.max(0,Array.from(text).length-1)*(spec.letterSpacingPx || 0), ascentPx:metrics.actualBoundingBoxAscent || spec.sizePx*.8, descentPx:metrics.actualBoundingBoxDescent || spec.sizePx*.2};
    };
    let current = 0, zoom = 1;
    const counter = document.createElement('span'); counter.className = 'help'; counter.setAttribute('aria-live','polite');
    const previous = toolbarButton('Anterior', () => {current--; draw();});
    const next = toolbarButton('Próximo', () => {current++; draw();});
    const smaller = toolbarButton('−', () => {zoom=Math.max(1,zoom-.25); size();});
    const larger = toolbarButton('+', () => {zoom=Math.min(3,zoom+.25); size();});
    smaller.setAttribute('aria-label','Diminuir slide'); larger.setAttribute('aria-label','Ampliar slide');
    root.querySelector('.preview-toolbar').replaceChildren(previous,counter,next,smaller,larger);
    const size = () => {body.style.width=`${zoom*100}%`; smaller.disabled=zoom<=1; larger.disabled=zoom>=3;};
    const draw = () => {
        const svg = renderSlideToSvg(pres,slides[current],{textLayout:'svg', measureText, resolveFamily:()=> 'Arial'});
        body.innerHTML = DOMPurify.sanitize(svg,{USE_PROFILES:{svg:true,svgFilters:true}, FORBID_TAGS:['script','foreignObject','a']});
        previous.disabled=current===0; next.disabled=current===slides.length-1;
        counter.textContent=`Slide ${current+1} de ${slides.length}`; body.setAttribute('aria-label',counter.textContent); size();
    };
    draw();
}

export function mountFilePreviews() {
    document.querySelectorAll('[data-file-preview]').forEach(root => {
        const status = root.querySelector('.preview-status'); const retry = root.querySelector('.preview-retry'); let running = false;
        const load = async () => {
            if (running) return;
            running=true; retry.hidden=true; root.dataset.previewState='loading'; status.textContent='Carregando pré-visualização…'; root.querySelector('.preview-toolbar').replaceChildren();
            try {
                const response = await fetch(root.dataset.src,{credentials:'same-origin', cache:'no-store', redirect:'error'});
                if (!response.ok) throw new Error('preview unavailable');
                await renderOffice(root,await response.arrayBuffer()); root.dataset.previewState='ready'; status.textContent='Pré-visualização carregada.';
            } catch {
                root.dataset.previewState='error'; status.textContent='Não foi possível carregar a prévia. Tente novamente; se a sessão expirou, entre de novo na área de membros.'; retry.hidden=false;
            } finally {running=false;}
        };
        retry.addEventListener('click',load); load();
    });
}
