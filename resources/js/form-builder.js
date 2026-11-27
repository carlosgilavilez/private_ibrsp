export default function formBuilder(initial = []) {
    let nextId = 0;
    const normalize = (field = {}) => ({
        uid: nextId++, label: field.label || '', type: field.type || 'text',
        required: [true, 1, '1'].includes(field.required),
        options: Array.isArray(field.options) ? field.options.join('\n') : (field.options || ''),
    });
    return {
        fields: (Array.isArray(initial) && initial.length ? initial : [{}]).map(normalize),
        add() { if (this.fields.length < 30) this.fields.push(normalize()); },
        move(index, direction) {
            const target = index + direction;
            if (target < 0 || target >= this.fields.length) return;
            const field = this.fields.splice(index, 1)[0];
            this.fields.splice(target, 0, field);
        },
        participationTemplate() {
            if (this.fields.some(field => field.label.trim())) return;
            this.fields = [
                {label:'Você participará da atividade?', type:'select', required:true, options:'Sim\nNão\nAinda não sei'},
                {label:'Quem irá participar com você? (opcional)', type:'textarea'},
                {label:'Observações (opcional)', type:'textarea'},
            ].map(normalize);
        },
    };
}
