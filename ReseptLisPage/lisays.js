document.getElementById("addRow").addEventListener("click", function() {
    const container = document.getElementById("aines-container");
    const ainesRow = document.querySelector(".aines-row");

    const newRow = ainesRow.cloneNode(true);

    newRow.querySelector("select").value = "";
    newRow.querySelector("input").value = "";

    container.appendChild(newRow);

})

document.getElementById("removeRow").addEventListener("click", function() {
    const container = document.getElementById("aines-container");
    const Row = document.querySelectorAll(".aines-row");

        if (Row.length > 1) {
            container.removeChild(Row[Row.length - 1]);
        }
    })