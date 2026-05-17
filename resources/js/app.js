// Filter dropdown toggle (client booking page)
// CSS selector is .mybookings-filter-wrap.filter-open so the class must go on filterWrap
const filterBtn  = document.getElementById("filterBtn");
const filterWrap = document.getElementById("filterWrap");

if (filterBtn && filterWrap) {
    filterBtn.addEventListener("click", function (e) {
        e.stopPropagation();
        filterWrap.classList.toggle("filter-open");
    });

    document.addEventListener("click", function (e) {
        if (!filterWrap.contains(e.target)) {
            filterWrap.classList.remove("filter-open");
        }
    });
}

// Profile dropdown toggle — guarded to prevent crash on pages without the element
const profileBtn = document.getElementById("profileBtn");
const profileDropdown = document.getElementById("profileDropdown");
const profileWrapper = document.getElementById("profileWrapper");

if (profileBtn && profileDropdown && profileWrapper) {
    profileBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        profileDropdown.classList.toggle("open");
    });

    document.addEventListener("click", (e) => {
        if (!profileWrapper.contains(e.target)) {
            profileDropdown.classList.remove("open");
        }
    });
}
