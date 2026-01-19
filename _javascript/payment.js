// Fetch the Stripe publishable key securely from backend via an endpoint or embed as PHP var
const stripePublicKey = 'pk_test_51RfR8AQ2DbmLVAsp4iAG1bx6MFyh8AyDNvZf889YMahekJFQ4QfqJoFp9pgYVGY05U3NNNxibn97l6M3UXtcz7wD00JMcVPgpn';  // Replace by server-rendered var or AJAX fetch

const stripe = Stripe(stripePublicKey);
const elements = stripe.elements();
const card = elements.create('card', {hidePostalCode: true});
card.mount('#card-element');

const form = document.getElementById('payment-form');
const submitBtn = document.getElementById('submit');
const cardErrors = document.getElementById('card-errors');
const nextSection = document.getElementById('next-section');

form.addEventListener('submit', async e => {
    e.preventDefault();
    submitBtn.disabled = true;
    cardErrors.textContent = '';

    // Request backend to create payment intent
    let response = await fetch('payment_handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action: 'create_payment_intent'})
    });

    let data = await response.json();

    if(data.error){
        cardErrors.textContent = data.error;
        submitBtn.disabled = false;
        return;
    }

    const {clientSecret} = data;

    const {error, paymentIntent} = await stripe.confirmCardPayment(clientSecret, {
        payment_method: {
            card: card,
            billing_details: {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
            }
        }
    });

    if(error){
        cardErrors.textContent = error.message;
        submitBtn.disabled = false;
    } else if(paymentIntent && paymentIntent.status === 'succeeded'){
        // Notify backend to save payment and unlock content
        let saveResponse = await fetch('payment_handler.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({action: 'save_payment', payment_intent_id: paymentIntent.id})
        });

        let saveData = await saveResponse.json();

        if(saveData.error){
            cardErrors.textContent = saveData.error;
            submitBtn.disabled = false;
            return;
        }

        nextSection.style.display = 'block';
        form.reset();
        submitBtn.disabled = false;
    }
});
