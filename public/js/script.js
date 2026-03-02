const crt = document.getElementById (
    "crt"
)
const crtt = document.getElementById (
    "crtt"
)
crtt.addEventListener (
    "click", () => {
        console.log(crt.value)
        localStorage.setItem("Cart", JSON.stringify([{id : crt.value}]))
    }
)
