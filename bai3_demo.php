<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Phép tính trên hai số</title>
<style>
    body { font-family: Arial; text-align: center; }
    h2 { color: purple; }
    .box {
        border: 1px solid purple;
        display: inline-block;
        padding: 20px;
        margin-top: 20px;
    }
    label { color: purple; }
    .btn-home {
        background-color: green;
        color: white;
        padding: 10px 20px;
        border: none;
        margin-top: 10px;
        cursor: pointer;
    }
</style>
</head>
<body>
<h2>PHÉP TÍNH TRÊN HAI SỐ</h2>

<div class="box">
    <form id="calcForm">
        <p><b style="color:red;">Chọn phép tính:</b>
            <input type="radio" name="pheptinh" value="cong" checked> Cộng
            <input type="radio" name="pheptinh" value="tru"> Trừ
            <input type="radio" name="pheptinh" value="nhan"> Nhân
            <input type="radio" name="pheptinh" value="chia"> Chia
            <input type="radio" name="pheptinh" value="nt"> Kiểm tra số nguyên tố
            <input type="radio" name="pheptinh" value="chan"> Kiểm tra số chẵn
        </p>

        <p><label>Số thứ nhất :</label>
        <input type="number" id="so1"></p>

        <p><label>Số thứ hai :</label>
        <input type="number" id="so2"></p>

        <button type="button" onclick="tinhToan()">Tính</button>
    </form>
</div>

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



<p id="ketqua"></p>

<script>
function laNguyenTo(n) {
    if (n < 2) return false;
    for (let i = 2; i <= Math.sqrt(n); i++) {
        if (n % i === 0) return false;
    }
    return true;
}

function tinhToan() {
    let so1 = parseFloat(document.getElementById("so1").value);
    let so2 = parseFloat(document.getElementById("so2").value);
    let pheptinh = document.querySelector('input[name="pheptinh"]:checked').value;
    let kq = "";

    switch(pheptinh) {
        case "cong": kq = so1 + so2; break;
        case "tru": kq = so1 - so2; break;
        case "nhan": kq = so1 * so2; break;
        case "chia": 
            if (so2 !== 0) kq = so1 / so2;
            else kq = "Không thể chia cho 0";
            break;
        case "nt":
            kq = laNguyenTo(so1) ? so1 + " là số nguyên tố" : so1 + " không phải số nguyên tố";
            break;
        case "chan":
            kq = (so1 % 2 === 0) ? so1 + " là số chẵn" : so1 + " là số lẻ";
            break;
    }

    document.getElementById("ketqua").innerHTML = "<b>Kết quả:</b> " + kq;
}
</script>
</body>
</html>
