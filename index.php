<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KnowHowit | OpenShift Sandbox Lab</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f172a;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .card {
            max-width: 760px;
            width: 100%;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 14px;
            padding: 36px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
        }
        .badge {
            display: inline-block;
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.4);
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 16px;
        }
        h1 {
            font-size: 32px;
            margin-bottom: 10px;
            color: #ffffff;
        }
        .subtitle {
            color: #94a3b8;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-bottom: 28px;
        }
        .box {
            background: #0f172a;
            border: 1px solid #283548;
            border-radius: 10px;
            padding: 16px;
        }
        .box-title {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .box-val {
            font-size: 16px;
            font-weight: 700;
            color: #38bdf8;
        }
        .topics {
            margin-bottom: 28px;
        }
        .topics h2 {
            font-size: 16px;
            color: #e2e8f0;
            margin-bottom: 10px;
        }
        .topics ul {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .topics li {
            background: #334155;
            color: #f1f5f9;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 13px;
        }
        .btn {
            display: inline-block;
            background: #dc2626;
            color: #fff;
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.2s ease;
        }
        .btn:hover {
            background: #b91c1c;
        }
        .footer {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #334155;
            font-size: 12.5px;
            color: #64748b;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge">YouTube Channel • KnowHowit</div>
        <h1>KnowHowit Tech & Cloud Lab</h1>
        <p class="subtitle">
            Practical walkthroughs on enterprise IT infrastructure, cloud resilience, cybersecurity,
            and modern AI tools — tested live on Red Hat OpenShift Developer Sandbox.
        </p>

        <div class="grid">
            <div class="box">
                <div class="box-title">Active Project</div>
                <div class="box-val">tharwats-dev</div>
            </div>
            <div class="box">
                <div class="box-title">Platform</div>
                <div class="box-val">OpenShift Sandbox</div>
            </div>
            <div class="box">
                <div class="box-title">Server Time (UTC)</div>
                <div class="box-val" id="clock">--:--:--</div>
            </div>
        </div>

        <div class="topics">
            <h2>Featured Focus Areas</h2>
            <ul>
                <li>Enterprise IT Resilience</li>
                <li>AI & Productivity Workflows</li>
                <li>Cloud & Containers</li>
                <li>Security & Governance</li>
            </ul>
        </div>

        <a class="btn" href="https://www.youtube.com/@KnowHowit" target="_blank">
            Visit KnowHowit on YouTube
        </a>

        <div class="footer">
            <span>Hosted via OpenShift Route</span>
            <span id="host-info"></span>
        </div>
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            document.getElementById('clock').textContent = now.toISOString().substr(11, 8);
        }
        document.getElementById('host-info').textContent = window.location.hostname;
        updateClock();
        setInterval(updateClock, 1000);
    </script>
</body>
</html>
