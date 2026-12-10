<?php
require_once 'data.php';
require_once 'functions.php';
$vards = '';
$epasts = '';
$izveletaisKurss = '';
$skaitsInput = '';
$kludas = [];
$rezultats = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vards = trim($_POST['vards'] ?? '');
    $epasts = trim($_POST['epasts'] ?? '');
    $izveletaisKurss = $_POST['kurss'] ?? '';
    $skaitsInput = trim($_POST['skaits'] ?? '');
    if ($vards === '') {
        $kludas[] = 'Ievadi vārdu!';
    }
    if ($epasts === '' || !filter_var($epasts, FILTER_VALIDATE_EMAIL)) {
        $kludas[] = 'Ievadi derīgu e-pastu.';
    }
    if (!array_key_exists($izveletaisKurss, $kursi)) {
        $kludas[] = 'Izvēlies kursu no saraksta.';
    }
    // parbauda vai vesels skaitlis no 1 lidz 5
    if (!preg_match('/^[0-9]+$/', $skaitsInput)) {
        $kludas[] = 'Dalībnieku skaitam jābūt veselam skaitlim no 1 līdz 5.';
    } else {
        $skaits = (int)$skaitsInput;
        if ($skaits < 1 || $skaits > 5) {
            $kludas[] = 'Dalībnieku skaitam jābūt no 1 līdz 5.';
        }
    }
    if (empty($kludas)) {
        $kursuDati = $kursi[$izveletaisKurss];
        $aprekins = aprekinatSummu($kursuDati['cena'], $skaits);
        $rezultats = [
            'vards' => $vards,
            'epasts' => $epasts,
            'kurss' => $kursuDati['nosaukums'],
            'skaits' => $skaits,
            'starpsumma' => $aprekins['starpsumma'],
            'atlaide' => $aprekins['atlaide'],
            'kopa' => $aprekins['kopa']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <title>Kursu pieteikuma kalkulators</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper">
    <h1>Kursu pieteikuma kalkulators</h1>
    <p>Pieejamo kursu skaits: <?php echo count($kursi); ?></p>
    <table>
        <thead>
            <tr>
                <th>Kods</th>
                <th>Kurss</th>
                <th>Cena</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($kursi as $kods => $info): ?>
                <tr>
                    <td><?php echo htmlspecialchars($kods); ?></td>
                    <td><?php echo htmlspecialchars($info['nosaukums']); ?></td>
                    <td><?php echo formatetNaudu($info['cena']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p class="piezime">Atlaide: 1–2 dalībniekiem 0%, 3–5 dalībniekiem 10% no kopējās summas.</p>
    <?php if (!empty($kludas)): ?>
        <div class="kludas">
            <h3>Kļūdas:</h3>
            <ul>
                <?php foreach ($kludas as $kluda): ?>
                    <li><?php echo htmlspecialchars($kluda); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form method="post" action="">
        <div class="lauks">
            <label for="vards">Vārds:</label>
            <input type="text" id="vards" name="vards" value="<?php echo htmlspecialchars($vards); ?>">
        </div>
        <div class="lauks">
            <label for="epasts">E-pasts:</label>
            <input type="text" id="epasts" name="epasts" value="<?php echo htmlspecialchars($epasts); ?>">
        </div>
        <div class="lauks">
            <label for="kurss">Kurss:</label>
            <select id="kurss" name="kurss">
                <option value="">-- Izvēlies kursu --</option>
                <?php foreach ($kursi as $kods => $info): ?>
                    <option value="<?php echo htmlspecialchars($kods); ?>" <?php if ($izveletaisKurss === $kods) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($info['nosaukums']); ?> (<?php echo formatetNaudu($info['cena']); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="lauks">
            <label for="skaits">Dalībnieku skaits (1–5):</label>
            <input type="text" id="skaits" name="skaits" value="<?php echo htmlspecialchars($skaitsInput); ?>">
        </div>
        <button type="submit">Aprēķināt</button>
    </form>
    <?php if ($rezultats !== null): ?>
        <div class="rezultats">
            <h2>Pieteikuma aprēķins</h2>
            <p><strong>Vārds:</strong> <?php echo htmlspecialchars($rezultats['vards']); ?></p>
            <p><strong>E-pasts:</strong> <?php echo htmlspecialchars($rezultats['epasts']); ?></p>
            <p><strong>Kurss:</strong> <?php echo htmlspecialchars($rezultats['kurss']); ?></p>
            <p><strong>Dalībnieku skaits:</strong> <?php echo htmlspecialchars((string)$rezultats['skaits']); ?></p>
            <p><strong>Starpsumma:</strong> <?php echo formatetNaudu($rezultats['starpsumma']); ?></p>
            <p><strong>Atlaide:</strong> <?php echo formatetNaudu($rezultats['atlaide']); ?></p>
            <p><strong>Kopā apmaksai:</strong> <?php echo formatetNaudu($rezultats['kopa']); ?></p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>