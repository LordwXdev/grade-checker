<?php
$students = [
    "20241001" => ["name" => "Alice Chen",    "math" => 92, "network" => 88, "database" => 95, "os" => 90],
    "20241002" => ["name" => "Bob Lin",       "math" => 78, "network" => 82, "database" => 74, "os" => 80],
    "20241003" => ["name" => "Carol Wu",      "math" => 85, "network" => 91, "database" => 88, "os" => 87],
    "20241004" => ["name" => "David Wang",    "math" => 60, "network" => 65, "database" => 70, "os" => 68],
    "20241005" => ["name" => "Emma Zhang",    "math" => 97, "network" => 94, "database" => 96, "os" => 98],
];

$pod  = gethostname();
$ip   = $_SERVER["SERVER_ADDR"] ?? "unknown";
$id   = $_GET["id"] ?? null;

// If curl or API call — return JSON
$isAPI = isset($_SERVER["HTTP_ACCEPT"]) && strpos($_SERVER["HTTP_ACCEPT"], "text/html") === false;
if ($isAPI && $id) {
    header("Content-Type: application/json");
    if (!isset($students[$id])) {
        http_response_code(404);
        echo json_encode(["error" => "Student not found", "pod" => $pod]);
        exit;
    }
    $s = $students[$id];
    $avg = round(($s["math"] + $s["network"] + $s["database"] + $s["os"]) / 4, 1);
    echo json_encode(["id" => $id, "name" => $s["name"], "grades" => $s, "average" => $avg, "pod" => $pod, "pod_ip" => $ip]);
    exit;
}

// Otherwise — return HTML page
$result = null;
if ($id) {
    if (isset($students[$id])) {
        $s = $students[$id];
        $avg = round(($s["math"] + $s["network"] + $s["database"] + $s["os"]) / 4, 1);
        $result = ["found" => true, "id" => $id, "data" => $s, "avg" => $avg];
    } else {
        $result = ["found" => false];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Checker</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #0f172a; color: #e2e8f0; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px; }
        .card { background: #1e293b; border-radius: 16px; padding: 40px; width: 100%; max-width: 500px; box-shadow: 0 20px 60px rgba(0,0,0,0.5); }
        h1 { font-size: 1.8rem; font-weight: 700; color: #38bdf8; margin-bottom: 6px; }
        p.sub { font-size: 0.9rem; color: #64748b; margin-bottom: 30px; }
        .form-group { display: flex; gap: 10px; margin-bottom: 24px; }
        input { flex: 1; padding: 12px 16px; border-radius: 8px; border: 1px solid #334155; background: #0f172a; color: #e2e8f0; font-size: 1rem; outline: none; }
        input:focus { border-color: #38bdf8; }
        button { padding: 12px 20px; background: #38bdf8; color: #0f172a; border: none; border-radius: 8px; font-weight: 700; font-size: 1rem; cursor: pointer; }
        button:hover { background: #7dd3fc; }
        .result { margin-top: 10px; }
        .student-name { font-size: 1.3rem; font-weight: 700; color: #f1f5f9; margin-bottom: 4px; }
        .student-id { font-size: 0.85rem; color: #64748b; margin-bottom: 20px; }
        .grades { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
        .grade-card { background: #0f172a; border-radius: 10px; padding: 14px; text-align: center; }
        .grade-card .subject { font-size: 0.75rem; color: #64748b; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; }
        .grade-card .score { font-size: 1.6rem; font-weight: 700; color: #38bdf8; }
        .average { background: #172554; border: 1px solid #1d4ed8; border-radius: 10px; padding: 14px; text-align: center; margin-bottom: 20px; }
        .average .label { font-size: 0.8rem; color: #93c5fd; margin-bottom: 4px; }
        .average .score { font-size: 2rem; font-weight: 700; color: #60a5fa; }
        .error { background: #1c0a0a; border: 1px solid #7f1d1d; border-radius: 10px; padding: 16px; color: #fca5a5; text-align: center; }
        .pod-info { margin-top: 20px; padding-top: 16px; border-top: 1px solid #1e293b; font-size: 0.75rem; color: #334155; text-align: center; }
        .hint { font-size: 0.8rem; color: #475569; margin-bottom: 16px; }
        .hint span { color: #38bdf8; font-family: monospace; }
    </style>
</head>
<body>
<div class="card">
    <h1>Grade Checker</h1>
    <p class="sub">Tamkang University — CSIE Department</p>

    <form method="GET">
        <div class="form-group">
            <input type="text" name="id" placeholder="Enter Student ID" value="<?= htmlspecialchars($id ?? '') ?>">
            <button type="submit">Check</button>
        </div>
    </form>

    <p class="hint">Try: <span>20241001</span>, <span>20241002</span>, <span>20241003</span></p>

    <?php if ($result): ?>
        <div class="result">
        <?php if ($result["found"]): ?>
            <div class="student-name"><?= $result["data"]["name"] ?></div>
            <div class="student-id">ID: <?= $result["id"] ?></div>
            <div class="grades">
                <div class="grade-card"><div class="subject">Math</div><div class="score"><?= $result["data"]["math"] ?></div></div>
                <div class="grade-card"><div class="subject">Network</div><div class="score"><?= $result["data"]["network"] ?></div></div>
                <div class="grade-card"><div class="subject">Database</div><div class="score"><?= $result["data"]["database"] ?></div></div>
                <div class="grade-card"><div class="subject">OS</div><div class="score"><?= $result["data"]["os"] ?></div></div>
            </div>
            <div class="average"><div class="label">Average Score</div><div class="score"><?= $result["avg"] ?></div></div>
        <?php else: ?>
            <div class="error">Student ID not found. Please try again.</div>
        <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="pod-info">Served by pod: <?= $pod ?> (<?= $ip ?>)</div>
</div>
</body>
</html>
