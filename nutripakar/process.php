<?php
require_once __DIR__ . '/db.php';
require_once 'expert_system.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kalkulator.php');
    exit;
}

$_SESSION['old_input'] = $_POST;

$jk = ($_POST['gender'] ?? 'male') === 'female' ? 'Wanita' : 'Pria';
$umur = (int) ($_POST['umur'] ?? 0);
$tinggi = (float) ($_POST['tinggi'] ?? 0);
$berat = (float) ($_POST['berat'] ?? 0);
$aktivitas = $_POST['aktivitas'] ?? 'moderate';
$goalMap = [
    'bulking' => 'Bulking',
    'cutting' => 'Cutting',
    'maintenance' => 'Maintenance',
];
$goalKey = $_POST['goal'] ?? 'maintenance';
$goal = $goalMap[$goalKey] ?? 'Maintenance';
$vegetarian = !empty($_POST['vegetarian']);

$allowed = ['sedentary', 'light', 'moderate', 'very', 'extra'];
if (!in_array($aktivitas, $allowed, true)) $aktivitas = 'moderate';

if ($umur < 12 || $umur > 100 || $tinggi < 100 || $tinggi > 250 || $berat < 30 || $berat > 250) {
    $_SESSION['form_error'] = 'Data di luar rentang. Umur 12–100, tinggi 100–250 cm, berat 30–250 kg.';
    header('Location: kalkulator.php');
    exit;
}

$bmi = hitungBMI($berat, $tinggi);
$katBMI = kategoriBMI($bmi);
$bmr = hitungBMR($jk, $berat, $tinggi, $umur);
$actMult = getActivityMultiplier($aktivitas);
$tdee = round($bmr * $actMult);
$nutrisi = hitungNutrisiGoal($tdee, $berat, $goal);
$inferensi = inferensiMenuForwardChaining($pdo, $nutrisi, $vegetarian);

$_SESSION['hasil'] = [
    'jk' => $jk,
    'umur' => $umur,
    'tinggi' => $tinggi,
    'berat' => $berat,
    'aktivitas' => $aktivitas,
    'goal' => $goal,
    'vegetarian' => $vegetarian,
    'bmi' => $bmi,
    'katBMI' => $katBMI,
    'bmr' => $bmr,
    'tdee' => $tdee,
    'nutrisi' => $nutrisi,
    'inferensi' => $inferensi,
];
unset($_SESSION['form_error']);
unset($_SESSION['old_input']);

header('Location: dasbor.php');
exit;
