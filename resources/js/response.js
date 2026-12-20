/**
 * Project Luna — Recipient Voluntary Response Interactions
 */

export function initResponseForm() {
    const form = document.querySelector('[data-response-form]');
    if (!form) {
        return;
    }

    const optionLabels = Array.from(form.querySelectorAll('.response-option'));
    const radios = Array.from(form.querySelectorAll('input[type="radio"][name="response"]'));
    const textarea = form.querySelector('textarea[name="optional_message"]');
    const counter = form.querySelector('[data-char-counter]');
    const submitBtn = form.querySelector('[data-response-submit]');

    function syncSelectedOption() {
        optionLabels.forEach((label) => {
            const radio = label.querySelector('input[type="radio"]');
            label.classList.toggle('response-option--selected', Boolean(radio && radio.checked));
        });
    }

    radios.forEach((radio) => {
        radio.addEventListener('change', syncSelectedOption);
    });
    syncSelectedOption();

    if (textarea && counter) {
        const maxLength = parseInt(textarea.getAttribute('maxlength') || '2000', 10);
        const updateCounter = () => {
            const count = textarea.value.length;
            counter.textContent = `${count.toLocaleString()} / ${maxLength.toLocaleString()}`;
        };
        textarea.addEventListener('input', updateCounter);
        updateCounter();
    }

    form.addEventListener('submit', () => {
        if (submitBtn && !submitBtn.disabled) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Saving gently...';
        }
    });
}
