<script>
    (() => {
        const normalizeText = (value, mode) => {
            const text = value.trim().replace(/\s+/gu, ' ').toLocaleLowerCase('id-ID');

            if (mode === 'title') {
                return text.replace(/(^|[\s'-])(\p{L})/gu, (_, separator, letter) =>
                    separator + letter.toLocaleUpperCase('id-ID')
                );
            }

            return text.replace(/^(\p{L})/u, (letter) => letter.toLocaleUpperCase('id-ID'));
        };

        const fields = [...document.querySelectorAll('[data-text-case]')];
        const formatField = (field) => {
            field.value = normalizeText(field.value, field.dataset.textCase);
        };

        fields.forEach((field) => field.addEventListener('blur', () => formatField(field)));

        [...new Set(fields.map((field) => field.form).filter(Boolean))].forEach((form) => {
            form.addEventListener('submit', () => {
                fields.filter((field) => field.form === form).forEach(formatField);
            });
        });
    })();
</script>
