console.log("Main script loaded");

// Hero бетінде алтын жылтыр эффекті
document.addEventListener("DOMContentLoaded", () => {
    const hero = document.querySelector(".hero");

    for (let i = 0; i < 35; i++) {
        const spark = document.createElement("div");
        spark.classList.add("spark");
        spark.style.left = Math.random() * 100 + "%";
        spark.style.top = Math.random() * 100 + "%";
        spark.style.animationDuration = (2 + Math.random() * 3) + "s";
        hero.appendChild(spark);
    }
});