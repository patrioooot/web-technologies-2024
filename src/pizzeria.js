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

const pizzaSelect = document.getElementById("pizzaType");
const sizeSelect = document.getElementById("size");
const resultField = document.getElementById("result");

pizzaSelect.addEventListener("change", () => {
    document.getElementById("sizeDiv").classList.remove("hidden");
});

sizeSelect.addEventListener("change", () => {
    document.getElementById("toppingsDiv").classList.remove("hidden");
    document.getElementById("calculateBtn").classList.remove("hidden");
});

document.getElementById("calculateBtn").addEventListener("click", () => {
    const selectedPizza = pizzaSelect.value;
    const selectedSize = sizeSelect.value;

    if (!selectedPizza || !selectedSize) {
        alert("Выберите пиццу и размер.");
        return;
    }

    const order = new Pizza(selectedPizza, selectedSize);

    document.querySelectorAll("#toppingsDiv input[type='checkbox']").forEach(item => {
        if (item.checked) {
            order.addTopping(item.value);
        }
    });

    resultField.textContent =
        `Цена: ${order.calculatePrice()} рублей\nКалорийность: ${order.calculateCalories()} Ккал`;
});