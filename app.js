// Global variables
let currentSession = null;
let updateInterval = null;
let lastUpdateTime = null;
let isPaused = false;

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    loadSession();
    setupEventListeners();
    setupKeyboardShortcuts();
});

// Setup event listeners
function setupEventListeners() {
    // Sync input fields with sliders
    document.getElementById('speedSlider').addEventListener('input', function() {
        document.getElementById('speedInput').value = this.value;
    });

    document.getElementById('speedInput').addEventListener('input', function() {
        document.getElementById('speedSlider').value = this.value;
    });

    document.getElementById('sellingSpeedSlider').addEventListener('input', function() {
        document.getElementById('speedInput').value = this.value;
        document.getElementById('speedSlider').value = this.value;
    });

    // Update settings when changed
    ['rateInput', 'speedInput', 'targetInput', 'intervalInput'].forEach(id => {
        document.getElementById(id).addEventListener('change', updateSettings);
    });
}

// Setup keyboard shortcuts
function setupKeyboardShortcuts() {
    document.addEventListener('keydown', function(e) {
        if (e.target.tagName === 'INPUT') return;
        
        if (e.code === 'Space') {
            e.preventDefault();
            if (currentSession && currentSession.status === 'running') {
                pauseSelling();
            } else if (currentSession && currentSession.status === 'paused') {
                startSelling();
            } else {
                startSelling();
            }
        } else if (e.code === 'KeyS') {
            e.preventDefault();
            stopSelling();
        }
    });
}

// Load or create session
async function loadSession() {
    try {
        const response = await fetch('api.php?action=get_session');
        const data = await response.json();
        
        if (data.success && data.session) {
            currentSession = data.session;
            updateUI();
            
            // Resume if session was running
            if (currentSession.status === 'running') {
                startUpdateLoop();
            }
        } else {
            // Create new session
            await createNewSession();
        }
    } catch (error) {
        console.error('Error loading session:', error);
        await createNewSession();
    }
}

// Create new session
async function createNewSession() {
    const ratePerMb = parseFloat(document.getElementById('rateInput').value);
    const speedMbs = parseFloat(document.getElementById('speedInput').value);
    const targetMb = parseFloat(document.getElementById('targetInput').value);
    const updateInterval = parseInt(document.getElementById('intervalInput').value);
    
    try {
        const response = await fetch('api.php?action=create_session', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                rate_per_mb: ratePerMb,
                speed_mbs: speedMbs,
                target_mb: targetMb,
                update_interval: updateInterval
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            await loadSession();
        }
    } catch (error) {
        console.error('Error creating session:', error);
    }
}

// Update UI with current session data
function updateUI() {
    if (!currentSession) return;
    
    // Update session info
    document.getElementById('sessionIdDisplay').textContent = currentSession.session_id;
    document.getElementById('sessionIdInput').value = currentSession.session_id;
    document.getElementById('statusDisplay').textContent = capitalizeFirst(currentSession.status);
    
    // Update stats
    document.getElementById('dataSold').textContent = parseFloat(currentSession.data_sold).toFixed(1);
    document.getElementById('earnings').textContent = Math.round(currentSession.earnings);
    document.getElementById('targetDisplay').textContent = currentSession.target_mb;
    
    // Update progress
    const progress = parseFloat(currentSession.progress);
    document.getElementById('progressBar').style.width = progress + '%';
    document.getElementById('progressPercent').textContent = progress.toFixed(1);
    
    // Update elapsed time
    const elapsed = formatTime(Math.floor(currentSession.elapsed_time / 1000));
    document.getElementById('elapsedTime').textContent = elapsed;
    
    // Calculate ETA
    if (currentSession.status === 'running' && currentSession.speed_mbs > 0) {
        const remaining = currentSession.target_mb - currentSession.data_sold;
        const etaSeconds = remaining / currentSession.speed_mbs;
        document.getElementById('eta').textContent = formatTime(Math.floor(etaSeconds));
    } else {
        document.getElementById('eta').textContent = '00:00';
    }
    
    // Update input fields
    document.getElementById('rateInput').value = currentSession.rate_per_mb;
    document.getElementById('ratePerMbInput').value = currentSession.rate_per_mb;
    document.getElementById('speedInput').value = currentSession.speed_mbs;
    document.getElementById('speedSlider').value = currentSession.speed_mbs;
    document.getElementById('sellingSpeedSlider').value = currentSession.speed_mbs;
    document.getElementById('targetInput').value = currentSession.target_mb;
    document.getElementById('intervalInput').value = currentSession.update_interval;
    
    // Update button states
    updateButtonStates();
}

// Update button states based on session status
function updateButtonStates() {
    const startBtn = document.getElementById('startBtn');
    const pauseBtn = document.getElementById('pauseBtn');
    const stopBtn = document.getElementById('stopBtn');
    const resetBtn = document.getElementById('resetBtn');
    
    if (currentSession.status === 'running') {
        startBtn.disabled = true;
        pauseBtn.disabled = false;
        stopBtn.disabled = false;
        resetBtn.disabled = true;
    } else if (currentSession.status === 'paused') {
        startBtn.disabled = false;
        startBtn.innerHTML = '▶ Resume';
        pauseBtn.disabled = true;
        stopBtn.disabled = false;
        resetBtn.disabled = true;
    } else {
        startBtn.disabled = false;
        startBtn.innerHTML = '▶ Start Selling';
        pauseBtn.disabled = true;
        stopBtn.disabled = true;
        resetBtn.disabled = false;
    }
}

// Start selling
async function startSelling() {
    if (!currentSession) return;
    
    try {
        const response = await fetch('api.php?action=start_session', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ session_id: currentSession.id })
        });
        
        const data = await response.json();
        
        if (data.success) {
            currentSession.status = 'running';
            lastUpdateTime = Date.now();
            startUpdateLoop();
            updateUI();
        }
    } catch (error) {
        console.error('Error starting session:', error);
    }
}

// Pause selling
async function pauseSelling() {
    if (!currentSession) return;
    
    try {
        const response = await fetch('api.php?action=pause_session', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ session_id: currentSession.id })
        });
        
        const data = await response.json();
        
        if (data.success) {
            currentSession.status = 'paused';
            stopUpdateLoop();
            updateUI();
        }
    } catch (error) {
        console.error('Error pausing session:', error);
    }
}

// Stop selling and withdraw
async function stopSelling() {
    if (!currentSession) return;
    
    if (!confirm(`Withdraw ₹${Math.round(currentSession.earnings)} to your account?`)) {
        return;
    }
    
    try {
        const response = await fetch('api.php?action=stop_session', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ session_id: currentSession.id })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(`Successfully withdrawn ₹${Math.round(data.earnings)} to your account!`);
            currentSession.status = 'stopped';
            stopUpdateLoop();
            updateUI();
        }
    } catch (error) {
        console.error('Error stopping session:', error);
    }
}

// Reset session
async function resetSession() {
    if (!currentSession) return;
    
    if (!confirm('Reset session? All progress will be lost.')) {
        return;
    }
    
    try {
        const response = await fetch('api.php?action=reset_session', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ session_id: currentSession.id })
        });
        
        const data = await response.json();
        
        if (data.success) {
            await loadSession();
        }
    } catch (error) {
        console.error('Error resetting session:', error);
    }
}

// Update settings
async function updateSettings() {
    if (!currentSession || currentSession.status === 'running') return;
    
    const ratePerMb = parseFloat(document.getElementById('rateInput').value);
    const speedMbs = parseFloat(document.getElementById('speedInput').value);
    const targetMb = parseFloat(document.getElementById('targetInput').value);
    const updateIntervalVal = parseInt(document.getElementById('intervalInput').value);
    
    try {
        const response = await fetch('api.php?action=update_settings', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                session_id: currentSession.id,
                rate_per_mb: ratePerMb,
                speed_mbs: speedMbs,
                target_mb: targetMb,
                update_interval: updateIntervalVal
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            await loadSession();
        }
    } catch (error) {
        console.error('Error updating settings:', error);
    }
}

// Start update loop
function startUpdateLoop() {
    if (updateInterval) {
        clearInterval(updateInterval);
    }
    
    lastUpdateTime = Date.now();
    
    updateInterval = setInterval(async () => {
        if (currentSession && currentSession.status === 'running') {
            const now = Date.now();
            const elapsed = now - lastUpdateTime;
            lastUpdateTime = now;
            
            try {
                const response = await fetch('api.php?action=update_progress', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        session_id: currentSession.id,
                        elapsed_ms: elapsed
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    currentSession.data_sold = data.data_sold;
                    currentSession.earnings = data.earnings;
                    currentSession.progress = data.progress;
                    currentSession.elapsed_time = data.elapsed_time;
                    
                    updateUI();
                    
                    if (data.completed) {
                        currentSession.status = 'completed';
                        stopUpdateLoop();
                        alert('Target reached! Session completed.');
                    }
                }
            } catch (error) {
                console.error('Error updating progress:', error);
            }
        }
    }, currentSession.update_interval);
}

// Stop update loop
function stopUpdateLoop() {
    if (updateInterval) {
        clearInterval(updateInterval);
        updateInterval = null;
    }
}

// Helper functions
function formatTime(seconds) {
    const mins = Math.floor(seconds / 60);
    const secs = seconds % 60;
    return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
}

function capitalizeFirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}
