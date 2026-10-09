document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('mot-tracking-form');
    if (!form) return;

    const resultCard = document.getElementById('tracker-result');
    const loading = document.getElementById('tracker-loading');
    const errorDiv = document.getElementById('tracker-error');

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const orderId = document.getElementById('track_order_id').value.trim();
        const email = document.getElementById('track_email').value.trim();

        loading.style.display = 'block';
        resultCard.style.display = 'none';
        errorDiv.style.display = 'none';

        const apiUrl = (typeof motSettings !== 'undefined' && motSettings.apiUrl) 
            ? motSettings.apiUrl 
            : '/iranmdt/wp-json/custom/v1/track-order';

        fetch(apiUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ order_id: orderId, email: email })
        })
        .then(response => response.json())
        .then(data => {
            loading.style.display = 'none';

            if (data.code || !data.success) {
                errorDiv.innerText = data.message || 'سفارشی با این اطلاعات یافت نشد.';
                errorDiv.style.display = 'block';
                return;
            }

            document.getElementById('res-order-id').innerText = data.order_number;
            document.getElementById('res-order-date').innerText = data.date_created;
            document.getElementById('res-order-status').innerText = data.current_status;

            // به روزرسانی استپر
            const steps = document.querySelectorAll('.stepper-item');
            steps.forEach((stepEl, index) => {
                stepEl.classList.remove('completed', 'active');
                if (index + 1 < data.current_step) {
                    stepEl.classList.add('completed');
                } else if (index + 1 === data.current_step) {
                    stepEl.classList.add('active');
                }
            });

            // لیست اقلام و لینک محصول
            const itemsTbody = document.getElementById('res-order-items');
            if (itemsTbody) {
                itemsTbody.innerHTML = '';
                if (data.items && data.items.length > 0) {
                    data.items.forEach(item => {
                        const row = `
                            <tr>
                                <td><a href="${item.permalink}" target="_blank" class="mot-product-link">${item.name}</a></td>
                                <td>${item.quantity}</td>
                                <td>${item.total}</td>
                            </tr>
                        `;
                        itemsTbody.innerHTML += row;
                    });
                }
            }

            if (document.getElementById('res-shipping-total')) {
                document.getElementById('res-shipping-total').innerHTML = data.shipping_total;
                document.getElementById('res-payment-method').innerText = data.payment_method;
                document.getElementById('res-grand-total').innerHTML = data.grand_total;
            }

            resultCard.style.display = 'block';
        })
        .catch(err => {
            loading.style.display = 'none';
            errorDiv.innerText = 'ارتباط با سرور برقرار نشد.';
            errorDiv.style.display = 'block';
        });
    });
});