window.AirportPayHereCheckout = {
    open() {
        // Open during the Reserve Now click, before the asynchronous booking request.
        const name = 'airport_payhere_' + Date.now() + '_' + Math.random().toString(36).slice(2);
        const tab = window.open('about:blank', name);
        if (tab) {
            tab.opener = null;
            tab.document.title = 'Preparing PayHere checkout';
            tab.document.body.textContent = 'Saving your booking and preparing secure PayHere checkout…';
        }
        return tab;
    },
    close(tab) {
        if (tab && !tab.closed) tab.close();
    },
    submit(tab, checkout) {
        if (!tab || tab.closed) return false;
        if (!['https://sandbox.payhere.lk/pay/checkout', 'https://www.payhere.lk/pay/checkout'].includes(checkout.action)) {
            throw new Error('Invalid checkout destination.');
        }
        // Submit from the actual booking page so PayHere receives its domain as Referer.
        const doc = window.document;
        const form = doc.createElement('form');
        form.method = 'POST';
        form.action = checkout.action;
        form.target = tab.name;
        form.hidden = true;
        for (const [name, value] of Object.entries(checkout.fields)) {
            const input = doc.createElement('input');
            input.type = 'hidden'; input.name = name; input.value = value;
            form.appendChild(input);
        }
        doc.body.appendChild(form);
        form.submit();
        form.remove();
        return true;
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const choice = document.getElementById('payment-choice');
    const terms = document.getElementById('pay-now-terms');
    const form = document.getElementById('booking-form');
    if (!choice || !terms || !form) return;
    const updateTerms = () => { terms.hidden = choice.value !== 'pay_now'; };
    choice.addEventListener('change', updateTerms);
    form.addEventListener('reset', () => setTimeout(updateTerms, 0));
    updateTerms();
});
