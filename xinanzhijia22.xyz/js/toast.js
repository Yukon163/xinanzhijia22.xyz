function showToast(message) {
    var toast = document.createElement("div");
    toast.className = "toast";
    toast.innerHTML = message;
    document.body.appendChild(toast);
    toast.classList.add("show");
    setTimeout(function(){ toast.classList.remove("show"); document.body.removeChild(toast); }, 5000);
}