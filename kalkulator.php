<?php
    $display = '';

    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        if (isset($_POST['display'])){
            $display = $_POST['display'];
        }

        //   logika tombol untuk tampilkan di display
        if (isset($_POST['btn'])){
            $display .= $_POST['btn'];
        }

        // logika tombol untuk clear display
        if (isset($_POST['clear'])){
            $display = '';
        }

        // logika tombol untuk menghitung hasil
         if (isset($_POST["equal"])) {

        // menghapus karakter tidak diizinkan
        $exp = preg_replace("/[^0-9+\-.*\/()]/", "", $display);
        try {
            
            $result = eval("return ($exp);");
            $display = $result;
        } catch (Throwable $e) {
            $display = "Error";
        }
    }


    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="kotak-kalkulator">
        <form method="post" action="">
            <input type="text" class="display" name="display" readonly value="<?php echo htmlspecialchars($display); ?>">
            <div class="buttons">
            <!-- Baris 1 -->
            <button type="submit" name="clear" class="clear">C</button>
            <button type="submit" name="btn" value="(">(</button>
            <button type="submit" name="btn" value=")">)</button>
            <button type="submit" name="btn" value="/" class="operator">÷</button>

            <!-- Baris 2 -->
            <button type="submit" name="btn" value="7">7</button>
            <button type="submit" name="btn" value="8">8</button>
            <button type="submit" name="btn" value="9">9</button>
            <button type="submit" name="btn" value="*" class="operator">×</button>

            <!-- Baris 3 -->
            <button type="submit" name="btn" value="4">4</button>
            <button type="submit" name="btn" value="5">5</button>
            <button type="submit" name="btn" value="6">6</button>
            <button type="submit" name="btn" value="-" class="operator">−</button>

            <!-- Baris 4 -->
            <button type="submit" name="btn" value="1">1</button>
            <button type="submit" name="btn" value="2">2</button>
            <button type="submit" name="btn" value="3">3</button>
            <button type="submit" name="btn" value="+" class="operator">+</button>

            <!-- Baris 5 -->
            <button type="submit" name="btn" value="0">0</button>
            <button type="submit" name="btn" value=".">.</button>
            <button type="submit" name="equal" class="equal">=</button>
        </div>
        </form>
    </div>

</body>
</html>