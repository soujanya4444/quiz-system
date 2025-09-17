document.addEventListener("DOMContentLoaded", () => {
    const result = document.querySelector("#scoreResult");
    if (result) {
        let count = 0;
        const score = parseInt(result.dataset.score);
        const total = parseInt(result.dataset.total);
        const interval = setInterval(() => {
            if (count <= score) {
                result.innerText = `Score: ${count} / ${total}`;
                count++;
            } else {
                clearInterval(interval);
            }
        }, 100);
    }
});
