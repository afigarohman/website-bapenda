import Quill from 'quill';

function init() {
    document.querySelectorAll('[data-wa-editor]').forEach((el) => {
        const id = el.dataset.waEditor;
        const initialHtml = el.dataset.initialHtml || '';
        const initialText = el.dataset.initialText || '';
        const q = new Quill(el, { theme: 'snow' });
        if (initialHtml) {
            q.root.innerHTML = initialHtml;
        } else if (initialText) {
            q.setText(initialText);
        }
        window['waQuill_' + id] = q;
        const preview = document.getElementById('preview-' + id);
        const update = () => {
            if (!preview) return;
            let txt = q.getText();
            let html = txt.replace(/\*(.*?)\*/g, '<b>$1</b>')
                .replace(/_(.*?)_/g, '<i>$1</i>')
                .replace(/~(.*?)~/g, '<s>$1</s>');
            const reps = { '{nama_objek}': 'RM Sari Rasa Madiun', '{masa_pajak}': 'Desember 2026', '{tanggal_bayar}': '10 Januari 2027', '{tanggal_lapor}': '15 Januari 2027', '{jenis}': 'Pembayaran PBJT', '{catatan}': 'Foto bukti transfer buram', '{link}': 'https://bapenda.madiunkota.go.id/konfirmasi' };
            for (const k in reps) html = html.split(k).join(reps[k]);
            html = html.replace(/\n/g, '<br>');
            preview.innerHTML = html;
        };
        q.on('text-change', update);
        update();
        // insert helpers
        document.querySelectorAll('[data-insert-var="' + id + '"]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const ph = btn.dataset.var;
                const range = q.getSelection(true);
                q.insertText(range.index, ph);
                q.setSelection(range.index + ph.length);
                update();
            });
        });
        document.querySelectorAll('[data-insert-emoji="' + id + '"]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const em = btn.dataset.emoji;
                const range = q.getSelection(true);
                q.insertText(range.index, em);
                q.setSelection(range.index + em.length);
                update();
            });
        });
        // sync on form submit
        const form = document.getElementById('form-' + id);
        if (form) {
            form.addEventListener('submit', () => {
                const contentField = document.getElementById('content-' + id);
                const htmlField = document.getElementById('html-' + id);
                if (contentField) contentField.value = q.getText().trim();
                if (htmlField) htmlField.value = q.root.innerHTML;
            });
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}