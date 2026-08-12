const cart =
    JSON.parse(localStorage.getItem("cart")) || [];

const checkoutItems =
    document.getElementById("checkout-items");

const checkoutTotal =
    document.getElementById("checkout-total");

function renderCheckout() {

    let total = 0;

    checkoutItems.innerHTML = "";

    cart.forEach(item => {

        const subtotal =
            item.price * item.quantity;

        total += subtotal;

        checkoutItems.innerHTML += `

            <div class="checkout-item">

                <span>
                    ${item.name}
                    × ${item.quantity}
                </span>

                <strong>
                    ₱${subtotal.toFixed(2)}
                </strong>

            </div>

        `;
    });

    checkoutTotal.textContent =
        total.toFixed(2);
}

async function placeOrder() {

    if (cart.length === 0) {

        alert("Your cart is empty.");

        return;
    }

    const tableNumber =
        document
            .getElementById("table-number")
            .value
            .trim();

    if (!tableNumber) {

        alert("Please enter your table number.");

        return;
    }

    const items =
        cart.map(item => ({
            product_id: item.id,
            quantity: item.quantity
        }));

    try {

        const response =
            await fetch("api/orders.php", {

                method: "POST",

                headers: {
                    "Content-Type":
                        "application/json"
                },

                body: JSON.stringify({
                    table_number: tableNumber,
                    items: items
                })
            });

        const data =
            await response.json();

        if (!data.success) {

            alert(data.message);

            return;
        }

        localStorage.removeItem("cart");

        localStorage.setItem(
            "currentOrder",
            JSON.stringify(data)
        );

        window.location.href =
            "payment.html";

    } catch (error) {

        console.error(error);

        alert("Unable to place order.");
    }
}

renderCheckout();