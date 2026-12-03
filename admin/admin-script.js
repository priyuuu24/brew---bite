
const searchInput = document.getElementById("orderSearch");
const statusFilter = document.getElementById("statusFilter");

function filterOrders() {

    const searchText = searchInput.value.toLowerCase();
    const selectedStatus = statusFilter.value;

    const orderCards = document.querySelectorAll(".order-card");

    orderCards.forEach(card => {

        const name = card.dataset.name.toLowerCase();
        const phone = card.dataset.phone;
        const status = card.dataset.status;

        const matchesSearch =
            name.includes(searchText) ||
            phone.includes(searchText);

        const matchesStatus =
            selectedStatus === "all" ||
            status === selectedStatus;

        card.style.display =
            matchesSearch && matchesStatus ? "block" : "none";

    });
}

searchInput.addEventListener("input", filterOrders);
statusFilter.addEventListener("change", filterOrders);
