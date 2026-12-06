// script.js - Simple & Beginner Friendly JavaScript for Khabi Naki

document.addEventListener("DOMContentLoaded", function () {
    // 1. Live Search Filter for Food Menu
    const searchInput = document.getElementById("menuSearch");
    if (searchInput) {
        searchInput.addEventListener("keyup", function () {
            const query = searchInput.value.toLowerCase().trim();
            const foodCards = document.querySelectorAll(".food-card");

            foodCards.forEach(function (card) {
                const title = card.querySelector(".food-title").innerText.toLowerCase();
                const desc = card.querySelector(".food-desc").innerText.toLowerCase();
                const category = card.querySelector(".food-category").innerText.toLowerCase();

                if (title.includes(query) || desc.includes(query) || category.includes(query)) {
                    card.style.display = "flex";
                } else {
                    card.style.display = "none";
                }
            });
        });
    }

    // 2. Simple Alert Notification for adding to cart
    const addButtons = document.querySelectorAll(".btn-add");
    addButtons.forEach(function (btn) {
        btn.addEventListener("click", function () {
            console.log("Adding food item to cart...");
        });
    });

    // 3. Simple Form Validation for Checkout
    const checkoutForm = document.getElementById("checkoutForm");
    if (checkoutForm) {
        checkoutForm.addEventListener("submit", function (e) {
            const phone = document.getElementById("phone").value.trim();
            const name = document.getElementById("name").value.trim();
            const address = document.getElementById("address").value.trim();

            if (name === "" || phone === "" || address === "") {
                alert("Please fill in all the required delivery details.");
                e.preventDefault();
                return false;
            }

            if (phone.length < 10) {
                alert("Please enter a valid phone number (at least 10 digits).");
                e.preventDefault();
                return false;
            }
        });
    }
});
