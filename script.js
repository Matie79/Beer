
document.addEventListener("DOMContentLoaded", () => {
    loadBeers();
    loadTopBeers();
});

function loadBeers() {
    fetch("get-beers.php")
        .then(res => res.json())
        .then(beers => {
            let table = document.getElementById("beer-table");
            let tbody = document.getElementById("beer-table-body");
            tbody.innerHTML = "";

            beers.forEach(beer => {
                let row = document.createElement("tr");
                row.innerHTML = 
                    `<td> ${beer.name} </td>
                     <td> ${beer.brewer} </td>
                     <td> ${beer.perc} %</td>
                     <td> ${beer.like_count}</td>
                    <td><button class="like-btn" onclick="likeBeer(${beer.id})">👍 Like</button></td>
                `;

                tbody.appendChild(row);
            });

            table.style.display = "table"; // Ensure table is visible
        });
}

function likeBeer(id) {
    fetch(`like-beer.php`, {
        method: 'POST',
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `beer_id=${id}`
    })
    .then(res => res.json())
    .then(response => {
        if (response.success) {
            loadBeers();
            loadTopBeers();
        } else {
            alert(response.message);
        }
    });
}

function loadTopBeers() {
    fetch("top-beers.php")
        .then(res => res.json())
        .then(beers => {
            let table = document.getElementById("top-table");
            let tbody = document.getElementById("top-beer-table");
            tbody.innerHTML = "";

            beers.forEach(beer => {
                let row = document.createElement("tr");
                row.innerHTML = 
                    `<td> ${beer.name} </td>
                     <td> ${beer.brewer} </td>
                     <td> ${beer.perc} %</td>
                     <td> ${beer.like_count}</td>
                    
                `;

                tbody.appendChild(row);
            });

            table.style.display = "table"; // Ensure table is visible
        });
}
