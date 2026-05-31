class Pizza {
    static PIZZAS = {
        "Маргарита": { price: 500, calories: 300 },
        "Пепперони": { price: 800, calories: 400 },
        "Баварская": { price: 700, calories: 450 }
    };

    static SIZES = {
        "Большая": { price: 200, calories: 200 },
        "Маленькая": { price: 100, calories: 100 }
    };

    static EXTRAS = {
        "сливочная моцарелла": { price: 50, calories: 20 },
        "сырный борт": { price_small: 150, price_large: 300, calories: 50 },
        "чедер и пармезан": { price_small: 150, price_large: 300, calories: 50 }
    };

    constructor(type, size) {
        if (!Pizza.PIZZAS[type]) throw new Error("Неизвестный тип пиццы");
        if (!Pizza.SIZES[size]) throw new Error("Неизвестный размер пиццы");

        this.type = type;
        this.size = size;
        this.extras = [];
    }

    addTopping(extra) {
        if (!Pizza.EXTRAS[extra]) throw new Error("Неизвестная добавка");
        this.extras.push(extra);
    }

    calculatePrice() {
        let total = Pizza.PIZZAS[this.type].price + Pizza.SIZES[this.size].price;

        for (const extra of this.extras) {
            if (extra === "сырный борт" || extra === "чедер и пармезан") {
                total += this.size === "Маленькая"
                    ? Pizza.EXTRAS[extra].price_small
                    : Pizza.EXTRAS[extra].price_large;
            } else {
                total += Pizza.EXTRAS[extra].price;
            }
        }

        return total;
    }

    calculateCalories() {
        let calories = Pizza.PIZZAS[this.type].calories + Pizza.SIZES[this.size].calories;

        for (const extra of this.extras) {
            calories += Pizza.EXTRAS[extra].calories;
        }

        return calories;
    }
}

let selectedPizza = "";
let selectedSize = "";
const selectedExtras = [];

function updateOrderInfo() {

    if (!selectedPizza || !selectedSize) {
        document.getElementById("price").textContent = "0";
        document.getElementById("calories").textContent = "0";
        return;
    }

    const order = new Pizza(selectedPizza, selectedSize);

    selectedExtras.forEach(extra => {
        order.addTopping(extra);
    });

    document.getElementById("price").textContent =
        order.calculatePrice();

    document.getElementById("calories").textContent =
        order.calculateCalories();
}

document.querySelectorAll(".pizza-item").forEach(item => {

    item.addEventListener("click", () => {

        document.querySelectorAll(".pizza-item")
            .forEach(card => card.classList.remove("selected"));

        item.classList.add("selected");

        selectedPizza = item.dataset.type;

        updateOrderInfo();
    });

});

document.querySelectorAll('input[name="size"]').forEach(radio => {

    radio.addEventListener("change", () => {

        selectedSize = radio.value;

        document.querySelectorAll(".size-option")
            .forEach(option => option.classList.remove("selected"));

        radio.parentElement.classList.add("selected");

        updateOrderInfo();
    });

});

document.querySelectorAll(".topping-item").forEach(item => {

    item.addEventListener("click", () => {

        item.classList.toggle("selected");

        const topping = item.dataset.topping;

        const index = selectedExtras.indexOf(topping);

        if (index >= 0) {
            selectedExtras.splice(index, 1);
        } else {
            selectedExtras.push(topping);
        }

        updateOrderInfo();
    });

});

document.getElementById("calculateBtn")
    .addEventListener("click", () => {

        if (!selectedPizza || !selectedSize) {
            alert("Выберите пиццу и размер.");
            return;
        }

        const order = new Pizza(selectedPizza, selectedSize);

        selectedExtras.forEach(extra => {
            order.addTopping(extra);
        });

        document.getElementById("result").textContent =
            `Цена: ${order.calculatePrice()} рублей\nКалорийность: ${order.calculateCalories()} Ккал`;
    });