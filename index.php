<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Data Selling</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #0a0e27 0%, #1a1f3a 100%);
            color: #ffffff;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            padding: 20px 0;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .title {
            font-size: 24px;
            font-weight: 600;
        }

        .session-badge {
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-item h3 {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 8px;
            font-weight: 400;
        }

        .stat-item .value {
            font-size: 32px;
            font-weight: 700;
        }

        .progress-section {
            margin-bottom: 25px;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .progress-bar {
            height: 8px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #00d4ff 100%);
            border-radius: 10px;
            transition: width 0.3s ease;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.6);
        }

        .controls {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .btn {
            padding: 14px 24px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .btn-warning:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(245, 87, 108, 0.3);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary:hover:not(:disabled) {
            background: rgba(255, 255, 255, 0.15);
        }

        .hint {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.5);
            line-height: 1.6;
        }

        .settings-group {
            margin-bottom: 20px;
        }

        .settings-group label {
            display: block;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 8px;
        }

        .input-field {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: white;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .input-field:focus {
            outline: none;
            border-color: #667eea;
            background: rgba(255, 255, 255, 0.08);
        }

        .slider-container {
            margin-top: 10px;
        }

        .slider {
            width: 100%;
            height: 6px;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.1);
            outline: none;
            -webkit-appearance: none;
        }

        .slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            cursor: pointer;
        }

        .slider::-moz-range-thumb {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            cursor: pointer;
            border: none;
        }

        .example-text {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.6);
            margin-top: 8px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 10px;
            }

            .card {
                padding: 20px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <div class="logo">📡</div>
                <h1 class="title">Live Data Selling</h1>
            </div>
            <div class="session-badge">
                Session #<span id="sessionIdDisplay">----</span> • <span id="statusDisplay">Stopped</span>
            </div>
        </div>

        <div class="card">
            <div class="stats">
                <div class="stat-item">
                    <h3>Session Data Sold</h3>
                    <div class="value"><span id="dataSold">0.0</span> MB</div>
                </div>
                <div class="stat-item">
                    <h3>Session Earnings</h3>
                    <div class="value">₹<span id="earnings">0</span></div>
                </div>
            </div>

            <div class="progress-section">
                <div class="progress-header">
                    <span>Target</span>
                    <span><span id="targetDisplay">500</span> MB</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" id="progressBar" style="width: 0%"></div>
                </div>
                <div class="progress-info">
                    <span>Session Progress: <strong id="progressPercent">0.0</strong>%</span>
                    <span>⏱ <span id="elapsedTime">00:00</span> elapsed • ETA: <span id="eta">00:00</span></span>
                </div>
            </div>

            <div class="controls">
                <button class="btn btn-primary" id="startBtn" onclick="startSelling()">
                    ▶ Start Selling
                </button>
                <button class="btn btn-secondary" id="pauseBtn" onclick="pauseSelling()" disabled>
                    ⏸ Pause
                </button>
                <button class="btn btn-warning" id="stopBtn" onclick="stopSelling()" disabled>
                    ⏹ Stop & Withdraw
                </button>
                <button class="btn btn-secondary" id="resetBtn" onclick="resetSession()">
                    ↻ Reset
                </button>
            </div>

            <p class="hint">
                This is real data is used or transferred. Shortcuts: <kbd>Space</kbd> start/pause, <kbd>S</kbd> stop.
            </p>
        </div>

        <div class="card">
            <div class="settings-group">
                <label>Rate (₹/MB)</label>
                <input type="number" class="input-field" id="rateInput" value="1.70" step="0.01" min="0.01">
            </div>

            <div class="settings-group">
                <label>Speed (MB/s)</label>
                <input type="number" class="input-field" id="speedInput" value="5.0" step="0.1" min="0.1">
                <div class="slider-container">
                    <input type="range" class="slider" id="speedSlider" min="0.1" max="10" step="0.1" value="5.0">
                </div>
            </div>

            <div class="settings-group">
                <label>Rate (₹ per MB)</label>
                <input type="number" class="input-field" id="ratePerMbInput" value="1.70" step="0.01" min="0.01">
                <p class="example-text">Example: 500 MB for ₹850 ≈ ₹1.7/MB</p>
            </div>

            <div class="settings-group">
                <label>Selling speed (MB/s)</label>
                <div class="slider-container">
                    <input type="range" class="slider" id="sellingSpeedSlider" min="0.1" max="10" step="0.1" value="5.0">
                </div>
            </div>

            <div class="settings-group">
                <label>Target (MB)</label>
                <input type="number" class="input-field" id="targetInput" value="500" step="10" min="10">
            </div>

            <div class="settings-group">
                <label>Seed Data Sold (MB)</label>
                <input type="number" class="input-field" id="seedDataInput" value="500" step="10" min="0">
            </div>

            <div class="settings-group">
                <label>Session ID</label>
                <input type="text" class="input-field" id="sessionIdInput" readonly>
            </div>

            <div class="settings-group">
                <label>Update Interval (ms)</label>
                <input type="number" class="input-field" id="intervalInput" value="250" step="50" min="50">
            </div>
        </div>
    </div>

    <script src="app.js"></script>
</body>
</html>
