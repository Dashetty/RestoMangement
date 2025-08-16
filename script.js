document.addEventListener("DOMContentLoaded", () => {
    const forms = document.querySelectorAll("form");

    forms.forEach((form) => {
        if (form.id !== "menuForm") {
            form.addEventListener("submit", (e) => {
                e.preventDefault();

                const formData = new FormData(form);
                const action = form.getAttribute("action");
                const submitButton = form.querySelector("button[type='submit']");
                submitButton.disabled = true;

                fetch(action, {
                    method: "POST",
                    body: formData,
                })
                .then(response => response.text())
                .then(data => {
                    alert(data);
                    form.reset();
                })
                .catch(error => {
                    alert("Error: " + error.message);
                })
                .finally(() => {
                    submitButton.disabled = false;
                });
            });
        }
    });
});

function calculateTotal() {
    const checkboxes = document.querySelectorAll('#menuForm input[type="checkbox"]:checked');
    let total = 0;
    checkboxes.forEach(item => {
        total += parseFloat(item.dataset.price);
    });
    document.getElementById('totalPrice').textContent = "Total Price: ₹" + total;
}
