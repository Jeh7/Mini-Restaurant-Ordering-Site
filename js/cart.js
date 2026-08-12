const cartItems =
    document.getElementById("cart-items");

const cartTotal =
    document.getElementById("cart-total");

function getCart() {

    return JSON.parse(
        localStorage.getItem("cart")
    ) || [];
}

function saveCart(cart) {

    localStorage.setItem(
        "cart",
        JSON.stringify(cart)
    );
}

function renderCart() {

    const cart = getCart();

    cartItems.innerHTML = "";

    if (cart.length === 0) {

        cartItems.innerHTML = `
            <div class="empty-cart">
                <h2>Your cart is empty.</h2>

                <a href="index.html">
                    Return to menu
                </a>
            </div>
        `;

        cartTotal.textContent = "0.00";

        return;
    }

    let total = 0;

    cart.forEach((item, index) => {

        const subtotal =
            item.price * item.quantity;

        total += subtotal;

        const element =
            document.createElement("div");

        element.className = "cart-item";

        element.innerHTML = `

            <div>
                <h3>${item.name}</h3>

                <p>
                    ₱${item.price.toFixed(2)}
                    each
                </p>
            </div>

            <div class="quantity">

                <button
                    onclick="changeQuantity(${index}, -1)">
                    -
                </button>

                <span>
                    ${item.quantity}
                </span>

                <button
                    onclick="changeQuantity(${index}, 1)">
                    +
                </button>

            </div>

            <strong>
                ₱${subtotal.toFixed(2)}
            </strong>

            <button
                class="remove"
                onclick="removeItem(${index})">

                Remove

            </button>
        `;

        cartItems.appendChild(element);
    });

    cartTotal.textContent =
        total.toFixed(2);
}

function changeQuantity(index, change) {

    const cart = getCart();

    cart[index].quantity += change;

    if (cart[index].quantity <= 0) {

        cart.splice(index, 1);
    }

    saveCart(cart);

    renderCart();
}

function removeItem(index) {

    const cart = getCart();

    cart.splice(index, 1);

    saveCart(cart);

    renderCart();
}

function goToCheckout() {

    const cart = getCart();

    if (cart.length === 0) {

        alert("Your cart is empty.");

        return;
    }

    window.location.href =
        "checkout.html";
}

renderCart();