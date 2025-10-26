<html>

<body>
    <?php
    $kecamatan = array(
        "Moyudan",
        "Minggir",
        "Seyegan",
        "Godean",
        "Gamping",
        "Mlati",
        "Depok",
        "Berbah",
        "Prambanan",
        "Kalasan",
        "Ngemplak",
        "Ngaglik",
        "Sleman",
        "Tempel",
        "Turi",
        "Pakem",
        "Cangkringan"
    );

    echo "<table border='1' cellspacing='0' cellpadding='5'>
        <tr>
            <th>Nomor</th>
            <th>Kecamatan</th>
        </tr>";

    $no = 1;
    foreach ($kecamatan as $nama) {
        echo "<tr>
                <td align='center'>$no</td>
                <td>$nama</td>
              </tr>";
        $no++;
    }

    echo "</table>";
    ?>
</body>

</html>