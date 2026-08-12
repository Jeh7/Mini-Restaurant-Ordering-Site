const productList = document.getElementById("product-list");

let products = [];

async function loadProducts() {

    try {

        const response =
            await fetch("api/products.php");

        const data =
            await response.json();

        if (!data.success) {
            throw new Error(data.message);
        }

        products = data.products;

        displayProducts(products);

    } catch (error) {

        productList.innerHTML = `
            <p class="error">
                Failed to load products.
            </p>
        `;

        console.error(error);
    }
}

function displayProducts(products) {

    productList.innerHTML = "";

    products.forEach(product => {

        const card = document.createElement("div");

        card.className = "product-card";

        card.innerHTML = `
            <div class="product-image">
                🍽️
            </div>

            <div class="product-info">

                <h3>${product.name}</h3>

                <p>
                    ${product.description || ""}
                </p>

                <strong>
                    ₱${Number(product.price).toFixed(2)}
                </strong>

                <button
                    onclick="addToCart(${product.id})">
                    Add to Cart
                </button>

            </div>
        `;

        productList.appendChild(card);
    });
}

function addToCart(productId) {

    const product =
        products.find(p => p.id == productId);

    if (!product) return;

    let cart =
        JSON.parse(localStorage.getItem("cart")) || [];

    const existing =
        cart.find(item => item.id == productId);

    if (existing) {

        existing.quantity++;

    } else {

        cart.push({
            id: product.id,
            name: product.name,
            price: Number(product.price),
            quantity: 1
        });
    }

    localStorage.setItem(
        "cart",
        JSON.stringify(cart)
    );

    updateCartCount();

    alert(`${product.name} added to cart!`);
}

function updateCartCount() {

    const cart =
        JSON.parse(localStorage.getItem("cart")) || [];

    const count =
        cart.reduce(
            (total, item) =>
                total + item.quantity,
            0
        );

    const element =
        document.getElementById("cart-count");

    if (element) {
        element.textContent = count;
    }
}

loadProducts();
updateCartCount();