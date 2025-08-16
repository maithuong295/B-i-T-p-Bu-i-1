<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Danh sách sách</title>
<style>
    table { border-collapse: collapse; width: 50%; margin: auto; }
    th, td { border: 1px solid black; padding: 8px; text-align: center; }
    a { text-decoration: none; color: blue; margin: 0 5px; }
    .pagination { text-align: center; margin-top: 10px; }
</style>
</head>
<body>

<table id="bookTable">
    <tr>
        <th>STT</th>
        <th>Tên sách</th>
        <th>Nội dung sách</th>
    </tr>
</table>

<div class="pagination" id="pagination"></div>

<br>
<div class="home-btn">
    <a href="index.php">Quay lại trang chủ</a>
</div>
<style>
    .home-btn {
        display: flex;
        justify-content: center; /* canh giữa ngang */
        margin-top: 20px;
    }

    .home-btn a {
        display: inline-block;
        padding: 10px 20px;
        border: 2px solid #333;
        border-radius: 8px;
        text-decoration: none;
        color: #333;
        background-color: #f9f9f9;
        font-weight: bold;
        transition: 0.3s;
    }

    .home-btn a:hover {
        background-color: #333;
        color: #fff;
    }
</style>



<script>
const books = [];
for (let i = 1; i <= 100; i++) {
    books.push({ ten: "Tensach" + i, noidung: "Noidung" + i });
}

const rowsPerPage = 10;
let currentPage = 1;
const totalPages = Math.ceil(books.length / rowsPerPage);

function renderTable(page) {
    const table = document.getElementById("bookTable");
    table.innerHTML = `
        <tr>
            <th>STT</th>
            <th>Tên sách</th>
            <th>Nội dung sách</th>
        </tr>
    `;
    const start = (page - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const pageBooks = books.slice(start, end);

    pageBooks.forEach((book, index) => {
        table.innerHTML += `
            <tr>
                <td>${start + index + 1}</td>
                <td>${book.ten}</td>
                <td>${book.noidung}</td>
            </tr>
        `;
    });
}

function renderPagination() {
    const pagination = document.getElementById("pagination");
    pagination.innerHTML = "";
    for (let i = 1; i <= totalPages; i++) {
        pagination.innerHTML += `<a href="#" onclick="goToPage(${i})">Trang ${i}</a>`;
    }
}

function goToPage(page) {
    currentPage = page;
    renderTable(page);
}

renderPagination();
renderTable(currentPage);
</script>

</body>
</html>
