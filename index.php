<!DOCTYPE html>
<html>
    <head>
        <title>Borang Biodata Pelajar</title>
        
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

        input, select {
            width: 95%;
            padding: 5px;
        }

        input[type="submit"] {
            width: auto;
            padding: 8px 20px;
        }
        </style>
    </head>

    <body>
        <h2>BORANG BIODATA PELAJAR</h2>
        <form action="proses.php" method="POST">

        <table>
            <tr>
                <td>Nama Pelajar</td>
                <td>
                    <input type="text" name="nama" required>
                </td>
            </tr>

            <tr>
                <td>No. Matrik</td>
                <td>
                    <input type="text" name="matrik" required>
                </td>
            </tr>

            <tr>
                <td>Umur</td>
                <td>
                    <input type="number" name="umur" required>
                </td>
            </tr>

            <tr>
                <td>Jantina</td>
                <td>
                    <select name="jantina">
                        <option value="">-- Pilih Jantina --</option>
                        <option value="Lelaki">Lelaki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Kursus</td>
                <td>
                    <input type="text" name="kursus" required>
                </td>
            </tr>

            <tr>
                <td>Semester</td>
                <td>
                    <input type="number" name="semester" required>
                </td>
            </tr>

            <tr>
                <td>Email</td>
                <td>
                    <input type="email" name="email" required>
                </td>
            </tr>
            </table>
            <br>
            <center><input type="submit" value="Hantar"></center>
        </form>
    </body>
</html>