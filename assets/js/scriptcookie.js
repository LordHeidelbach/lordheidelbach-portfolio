// Vent, til DOM'en er færdigindlæst
document.addEventListener("DOMContentLoaded", () => {
    const consentBox = document.getElementById("consentBox2");
    const acceptBtn = document.querySelector(".consentButton2");
    const rejectBtn = document.querySelector(".rejectButton2");

    // Tjek for eksisterende cookie
    const checkCookie = document.cookie.includes("CookieConsent=accepted");

    // Vis eller skjul consentBox baseret på cookie-status
    if (checkCookie) {
        consentBox.style.display = "none";
    } else {
        consentBox.style.display = "flex"; // Sørger for at consentBox vises, hvis cookie mangler
    }

    // Accept-knap event handler
    acceptBtn?.addEventListener("click", () => {
        document.cookie = "CookieConsent=accepted; max-age=" + 60 * 60 * 24 * 30; // 30 dages udløb
        consentBox.remove(); // Fjern consentBox fra DOM'en
    });

    // Reject-knap event handler
    rejectBtn?.addEventListener("click", () => {
        alert("Cookies afvist. Nogle funktioner kan være begrænsede.");
        consentBox.remove(); // Fjern consentBox fra DOM'en
    });
});
