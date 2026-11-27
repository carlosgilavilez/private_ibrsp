"""Package current browser assets and the explicitly reviewed preview views, without a database."""
from datetime import datetime, timezone
from pathlib import Path
from zipfile import ZipFile, ZipInfo, ZIP_DEFLATED
import hashlib, json

root=Path(__file__).resolve().parent.parent
now=datetime.now(timezone.utc)
output=root/'storage/app/private/releases'/f'ibrsp-preview-ui-{now:%Y%m%d-%H%M%S}.zip'
files={
    'ibrsp-app/resources/css/app.css':root/'resources/css/app.css',
    'ibrsp-app/resources/js/file-preview.js':root/'resources/js/file-preview.js',
    'ibrsp-app/resources/views/files/index.blade.php':root/'resources/views/files/index.blade.php',
    'ibrsp-app/resources/views/components/file-preview.blade.php':root/'resources/views/components/file-preview.blade.php',
    'public_html/third-party-notices.txt':root/'public/third-party-notices.txt',
    'public_html/.htaccess':root/'public/.htaccess',
    'ibrsp-app/package.json':root/'package.json',
    'ibrsp-app/package-lock.json':root/'package-lock.json',
}
files.update({'public_html/build/'+p.relative_to(root/'public/build').as_posix():p for p in (root/'public/build').rglob('*') if p.is_file()})
with ZipFile(output,'x',compression=ZIP_DEFLATED) as archive:
    for name,source in files.items():
        assert '.env' not in name and not name.endswith(('.sqlite','.db'))
        entry=ZipInfo(name,now.timetuple()[:6]); entry.compress_type=ZIP_DEFLATED
        archive.writestr(entry,source.read_bytes())
report={'archive':str(output),'sha256':hashlib.sha256(output.read_bytes()).hexdigest(),'bytes':output.stat().st_size,'database_included':False}
(root/'storage/app/private/project-context/forms-20261127/frontend-report.json').write_text(json.dumps(report,indent=2),encoding='utf-8')
print(json.dumps(report,indent=2))
