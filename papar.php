<?php
//mulakan session
session_start();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Papar Biodata Pelajar</title>
        
        <style>
        body {
            font-family: Arial;
        }

        h2 {
            text-align: center;
        }

        table {
            margin: auto;
            border-collapse: collapse;
            width: 50%;
        }

        td {
            border: 1px solid black;
            padding: 10px;
        }
    </style>

</head>

<body>

    <h2>BIODATA PELAJAR</h2>

    <table>

        <tr>
            <td>Nama Pelajar</td>
            <td><?php echo htmlspecialchars($_SESSION['nama']); ?></td>
        </tr>

        <tr>
            <td>No. Matrik</td>
            <td><?php echo htmlspecialchars($_SESSION['matrik']); ?></td>
        </tr>

        <tr>
            <td>Umur</td>
            <td><?php echo htmlspecialchars($_SESSION['umur']); ?></td>
        </tr>

        <tr>
            <td>Jantina</td>
            <td><?php echo htmlspecialchars($_SESSION['jantina']); ?></td>
        </tr>

        <tr>
            <td>Kursus</td>
            <td><?php echo htmlspecialchars($_SESSION['kursus']); ?></td>
        </tr>

        <tr>
            <td>Semester</td>
            <td><?php echo htmlspecialchars($_SESSION['semester']); ?></td>
        </tr>

        <tr>
            <td>Email</td>
            <td><?php echo htmlspecialchars($_SESSION['email']); ?></td>
        </tr>

    </table>

    <br>

    <center>
        <form action="index.php">
            <button>Kembali</button>
        </form>
    </center>
</body>
</html>