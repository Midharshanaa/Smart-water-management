<!DOCTYPE html>
<html lang="en">
<head>
<title>Smart Water Monitoring Dashboard</title>
<meta http-equiv="refresh" content="10">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Exo+2:wght@300;400;600&display=swap" rel="stylesheet">

<style>
:root {
    --bg: #060d1a;
    --panel: rgba(255,255,255,0.04);
    --border: rgba(0,220,180,0.18);
    --accent: #00ddb4;
    --accent2: #00aaff;
    --accent3: #ff6b35;
    --text: #e8f4f0;
    --muted: rgba(232,244,240,0.45);
    --red: #ff4757;
    --green: #2ed573;
    --glass: rgba(0,221,180,0.07);
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Exo 2', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    overflow-x: hidden;
}

/* Animated background */
body::before {
    content: '';
    position: fixed; inset: 0;
    background:
        radial-gradient(ellipse 80% 50% at 20% 20%, rgba(0,170,255,0.08) 0%, transparent 60%),
        radial-gradient(ellipse 60% 40% at 80% 80%, rgba(0,221,180,0.07) 0%, transparent 60%),
        radial-gradient(ellipse 40% 60% at 50% 50%, rgba(0,20,40,0.9) 0%, transparent 100%);
    pointer-events: none;
    z-index: 0;
}

/* Grid bg dots */
body::after {
    content: '';
    position: fixed; inset: 0;
    background-image: radial-gradient(circle, rgba(0,221,180,0.12) 1px, transparent 1px);
    background-size: 40px 40px;
    pointer-events: none;
    z-index: 0;
    opacity: 0.4;
}

.page-wrap { position: relative; z-index: 1; padding: 0 20px 60px; }

/* ===== HEADER ===== */
header {
    padding: 30px 40px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid var(--border);
    margin-bottom: 10px;
}

header .logo {
    font-family: 'Orbitron', sans-serif;
    font-size: 22px;
    font-weight: 900;
    letter-spacing: 2px;
    color: var(--accent);
    text-shadow: 0 0 20px rgba(0,221,180,0.5);
}

header .logo span { color: var(--accent2); }

.header-meta {
    font-size: 12px;
    color: var(--muted);
    text-align: right;
}

.live-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(46,213,115,0.15);
    border: 1px solid rgba(46,213,115,0.3);
    color: var(--green);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-family: 'Orbitron', sans-serif;
    letter-spacing: 1px;
    margin-top: 6px;
}

.live-dot {
    width: 7px; height: 7px;
    background: var(--green);
    border-radius: 50%;
    animation: blink 1.2s infinite;
    box-shadow: 0 0 6px var(--green);
}

@keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.2} }

/* ===== MODULE HEADINGS ===== */
.module-heading {
    margin: 52px 0 0;
    display: flex;
    align-items: stretch;
    gap: 0;
    border-radius: 12px 12px 0 0;
    overflow: hidden;
    position: relative;
}

.module-num {
    font-family: 'Orbitron', sans-serif;
    font-size: 11px;
    font-weight: 900;
    letter-spacing: 2px;
    padding: 10px 18px;
    display: flex;
    align-items: center;
    background: var(--mod-accent);
    color: #060d1a;
    white-space: nowrap;
    flex-shrink: 0;
    text-transform: uppercase;
}

.module-title-text {
    font-family: 'Orbitron', sans-serif;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    padding: 10px 22px;
    display: flex;
    align-items: center;
    background: rgba(255,255,255,0.04);
    border: 1px solid var(--mod-accent);
    border-left: none;
    color: var(--mod-accent);
    flex: 1;
    border-radius: 0 12px 0 0;
}

.module-title-text::after {
    content: '';
    flex: 1;
    height: 1px;
    margin-left: 18px;
    background: linear-gradient(to right, var(--mod-accent), transparent);
    opacity: 0.35;
}

/* ===== SECTION TITLES ===== */
.section-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 11px;
    letter-spacing: 3px;
    color: var(--muted);
    text-transform: uppercase;
    margin: 16px 0 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding-left: 4px;
}

.section-title::after {
    content: '';
    flex: 1;
    height: 1px;
    background: linear-gradient(to right, var(--border), transparent);
}

/* ===== GLASS PANEL ===== */
.panel {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 16px;
    backdrop-filter: blur(10px);
    padding: 24px;
}

/* ===== TANK SECTION ===== */
.top-section {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
    margin-top: 30px;
    align-items: flex-start;
}

.tank-block {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.tank-container {
    width: 180px;
    height: 320px;
    border: 3px solid rgba(0,221,180,0.5);
    border-radius: 20px;
    position: relative;
    overflow: hidden;
    background: rgba(0,20,40,0.6);
    box-shadow: 0 0 30px rgba(0,221,180,0.15), inset 0 0 20px rgba(0,0,0,0.5);
}

.tank-container::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 18px;
    border: 1px solid rgba(255,255,255,0.05);
}

.water {
    position: absolute;
    bottom: 0;
    width: 100%;
    height: 0%;
    background: linear-gradient(to top, #0044aa, #0099dd, #00ccff);
    transition: height 1.5s ease-in-out;
    opacity: 0.85;
}

.water::before {
    content: "";
    position: absolute;
    top: -15px;
    width: 200%;
    height: 30px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    animation: wave 2.5s infinite linear;
}

@keyframes wave {
    0% { transform: translateX(-50%); }
    100% { transform: translateX(0); }
}

.water-pct-label {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-family: 'Orbitron', sans-serif;
    font-size: 26px;
    font-weight: 700;
    color: white;
    text-shadow: 0 0 10px rgba(0,0,0,0.8);
    z-index: 2;
}

/* Level tick marks */
.tick {
    position: absolute;
    right: 8px;
    width: 12px;
    height: 1px;
    background: rgba(255,255,255,0.3);
    font-size: 9px;
    color: rgba(255,255,255,0.4);
    display: flex;
    align-items: center;
}

.tank-label {
    font-family: 'Orbitron', sans-serif;
    font-size: 13px;
    color: var(--accent);
    margin-top: 14px;
    letter-spacing: 1px;
}

/* ===== QUICK STATS (beside tank) ===== */
.quick-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    max-width: 400px;
}

.stat-card {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 18px 16px;
    backdrop-filter: blur(8px);
    transition: border-color 0.3s;
}

.stat-card:hover { border-color: rgba(0,221,180,0.4); }

.stat-label {
    font-size: 10px;
    color: var(--muted);
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 8px;
}

.stat-value {
    font-family: 'Orbitron', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: var(--accent);
}

.stat-unit {
    font-size: 11px;
    color: var(--muted);
    margin-top: 3px;
}

.stat-quality {
    font-size: 10px;
    padding: 2px 8px;
    border-radius: 10px;
    margin-top: 6px;
    display: inline-block;
    background: rgba(0,221,180,0.15);
    color: var(--accent);
    border: 1px solid rgba(0,221,180,0.2);
}

/* ===== GAUGES ===== */
.container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    margin-top: 10px;
    gap: 10px;
}

.gauge-wrapper {
    text-align: center;
}

.gauge-wrapper h3 {
    font-size: 12px;
    letter-spacing: 1px;
    color: var(--muted);
    text-transform: uppercase;
    margin-bottom: 12px;
    font-family: 'Exo 2', sans-serif;
    font-weight: 600;
}

.gauge {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    background: conic-gradient(var(--accent) calc(var(--value) * 1%), rgba(255,255,255,0.07) 0%);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 0 20px rgba(0,221,180,0.2);
    position: relative;
}

.gauge::after {
    content: '';
    position: absolute;
    inset: 6px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,0.05);
}

.gauge span {
    background: #0b1929;
    width: 96px;
    height: 96px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-family: 'Orbitron', sans-serif;
    font-size: 13px;
    color: var(--text);
    z-index: 1;
}

/* ===== LEAK BOXES ===== */
.leak-box {
    margin: 10px;
    padding: 22px 28px;
    border-radius: 14px;
    font-weight: 600;
    font-size: 15px;
    width: 260px;
    border: 2px solid;
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Exo 2', sans-serif;
}

.leak-yes {
    background: rgba(255,71,87,0.15);
    border-color: rgba(255,71,87,0.5);
    color: #ff4757;
    box-shadow: 0 0 20px rgba(255,71,87,0.2);
    animation: leak-pulse 1.5s infinite;
}

@keyframes leak-pulse {
    0%,100%{ box-shadow: 0 0 20px rgba(255,71,87,0.2); }
    50%{ box-shadow: 0 0 35px rgba(255,71,87,0.45); }
}

.leak-no {
    background: rgba(46,213,115,0.1);
    border-color: rgba(46,213,115,0.3);
    color: var(--green);
}

/* ===== PIPE SIMULATION ===== */
.pipe-sim {
    padding: 30px 30px 40px;
    margin-top: 10px;
}

.pipe-system {
    display: flex;
    flex-direction: column;
    gap: 60px;
}

.pipe-row {
    display: flex;
    align-items: center;
    gap: 0;
    position: relative;
}

.pipe-label {
    font-family: 'Orbitron', sans-serif;
    font-size: 11px;
    color: var(--muted);
    width: 60px;
    letter-spacing: 1px;
    flex-shrink: 0;
}

/* Outer pipe shell — always full width, visible as the pipe casing */
.pipe-track {
    flex: 1;
    height: 34px;
    background: rgba(255,255,255,0.04);
    border-radius: 17px;
    border: 2px solid rgba(255,255,255,0.1);
    position: relative;
    overflow: visible; /* IMPORTANT: allow drips to overflow below */
    margin: 0 16px;
    box-shadow: inset 0 2px 6px rgba(0,0,0,0.4), inset 0 -1px 3px rgba(255,255,255,0.04);
}

/* Inner flow fill */
.pipe-flow {
    position: absolute;
    top: 2px; left: 2px;
    height: calc(100% - 4px);
    border-radius: 14px;
    background: linear-gradient(to right, #0044aa, #00ccff, #00ddb4);
    transition: width 1.2s ease;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding-right: 12px;
    font-size: 10px;
    font-family: 'Orbitron', sans-serif;
    color: rgba(255,255,255,0.85);
    min-width: 70px;
    overflow: hidden;
}

/* Shimmer on normal flow */
.pipe-flow::after {
    content: '';
    position: absolute;
    top: 0; left: -60%;
    width: 50%;
    height: 100%;
    background: linear-gradient(to right, transparent, rgba(255,255,255,0.18), transparent);
    animation: shimmer 2.2s infinite;
    border-radius: 14px;
}

@keyframes shimmer {
    0%  { left: -60%; }
    100%{ left: 150%; }
}

/* Leak state — red flow */
.pipe-flow.leak-active {
    background: linear-gradient(to right, #7a0010, #cc1122, #ff4757);
}
.pipe-flow.leak-active::after {
    background: linear-gradient(to right, transparent, rgba(255,150,150,0.3), transparent);
    animation-duration: 0.7s;
}

/* ---- CRACK / BURST MARK on the pipe shell ---- */
.pipe-crack {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 22px;
    height: 34px;
    z-index: 10;
    pointer-events: none;
}

.pipe-crack svg {
    width: 100%;
    height: 100%;
    overflow: visible;
}

/* Crack glow pulse */
.crack-line {
    stroke: #ff4757;
    stroke-width: 2;
    fill: none;
    filter: drop-shadow(0 0 4px #ff4757);
    animation: crack-glow 1s infinite alternate;
}

@keyframes crack-glow {
    from { filter: drop-shadow(0 0 3px #ff4757); stroke-opacity: 1; }
    to   { filter: drop-shadow(0 0 8px #ff6b00); stroke-opacity: 0.7; }
}

/* ---- DRIP DROPS ---- */
.drip-zone {
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    height: 60px;
    pointer-events: none;
    overflow: visible;
}

/* Each individual drop */
.drip {
    position: absolute;
    top: 0;
    width: 8px;
    height: 10px;
    background: radial-gradient(ellipse at 40% 30%, rgba(255,120,130,0.9), #cc1133);
    border-radius: 50% 50% 60% 60%;
    box-shadow: 0 0 6px rgba(255,71,87,0.7);
    animation: drip-fall var(--dur, 1.4s) ease-in var(--delay, 0s) infinite;
    opacity: 0;
}

@keyframes drip-fall {
    0%   { transform: translateY(0) scaleY(0.6); opacity: 0; }
    8%   { opacity: 1; transform: translateY(2px) scaleY(1); }
    70%  { opacity: 0.9; transform: translateY(38px) scaleY(1.1); }
    85%  { opacity: 0.6; transform: translateY(50px) scaleY(0.8) scaleX(1.4); }
    100% { opacity: 0;   transform: translateY(56px) scaleY(0.2) scaleX(1.8); }
}

/* Splash ripple on ground */
.drip-splash {
    position: absolute;
    top: 52px;
    width: 14px;
    height: 4px;
    background: rgba(255,71,87,0.35);
    border-radius: 50%;
    animation: splash var(--dur, 1.4s) ease-out var(--delay, 0s) infinite;
    opacity: 0;
}

@keyframes splash {
    0%,78% { opacity: 0; transform: scaleX(0.3); }
    85%    { opacity: 0.8; transform: scaleX(1); }
    100%   { opacity: 0; transform: scaleX(1.6); }
}

.pipe-meta {
    font-size: 11px;
    color: var(--muted);
    width: 80px;
    flex-shrink: 0;
    text-align: right;
    font-family: 'Orbitron', sans-serif;
}

.pipe-status-badge {
    width: 108px;
    text-align: center;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-family: 'Orbitron', sans-serif;
    letter-spacing: 0.5px;
    flex-shrink: 0;
}

.badge-ok {
    background: rgba(46,213,115,0.15);
    color: var(--green);
    border: 1px solid rgba(46,213,115,0.3);
}

.badge-leak {
    background: rgba(255,71,87,0.2);
    color: var(--red);
    border: 1px solid rgba(255,71,87,0.4);
    animation: blink 0.8s infinite;
}

/* ===== USAGE ANALYSIS ===== */
.usage-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin-top: 10px;
}

.usage-card {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
}

.usage-card h4 {
    font-family: 'Orbitron', sans-serif;
    font-size: 11px;
    letter-spacing: 2px;
    color: var(--accent);
    margin-bottom: 20px;
    text-transform: uppercase;
}

/* Bar Chart */
.bar-chart {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    height: 100px;
}

.bar-col {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    height: 100%;
    justify-content: flex-end;
}

.bar {
    width: 100%;
    border-radius: 4px 4px 0 0;
    background: linear-gradient(to top, var(--accent2), var(--accent));
    transition: height 1s ease;
    min-height: 4px;
    position: relative;
    overflow: hidden;
}

.bar::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to right, transparent, rgba(255,255,255,0.15), transparent);
    animation: shimmer 3s infinite;
}

.bar-tick {
    font-size: 8px;
    color: var(--muted);
    font-family: 'Orbitron', sans-serif;
    white-space: nowrap;
}

/* Flow comparison */
.flow-compare {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.flow-bar-row {
    display: flex;
    align-items: center;
    gap: 12px;
}

.flow-bar-label {
    font-size: 11px;
    color: var(--muted);
    width: 50px;
    flex-shrink: 0;
}

.flow-bar-track {
    flex: 1;
    height: 12px;
    background: rgba(255,255,255,0.05);
    border-radius: 6px;
    overflow: hidden;
}

.flow-bar-fill {
    height: 100%;
    border-radius: 6px;
    transition: width 1s ease;
}

.fill-1 { background: linear-gradient(to right, var(--accent2), #00eeff); }
.fill-2 { background: linear-gradient(to right, var(--accent), #88ffdd); }

.flow-bar-val {
    font-size: 11px;
    font-family: 'Orbitron', sans-serif;
    color: var(--text);
    width: 55px;
    text-align: right;
}

/* Quality gauges */
.quality-row {
    display: flex;
    gap: 16px;
}

.q-item {
    flex: 1;
    text-align: center;
}

.q-label {
    font-size: 10px;
    color: var(--muted);
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.q-ring {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    margin: 0 auto 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.q-ring svg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    transform: rotate(-90deg);
}

.q-ring circle {
    fill: none;
    stroke-width: 5;
    stroke-linecap: round;
}

.q-inner {
    font-family: 'Orbitron', sans-serif;
    font-size: 13px;
    font-weight: 700;
    color: var(--text);
    z-index: 1;
}

.q-status {
    font-size: 9px;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--accent);
}

/* ===== BILLING ===== */
.billing-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 16px;
    margin-top: 10px;
}

.bill-card {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 22px 20px;
    text-align: center;
    transition: transform 0.2s, border-color 0.3s;
}

.bill-card:hover {
    transform: translateY(-3px);
    border-color: rgba(0,221,180,0.35);
}

.bill-icon {
    font-size: 28px;
    margin-bottom: 10px;
}

.bill-title {
    font-size: 10px;
    letter-spacing: 2px;
    color: var(--muted);
    text-transform: uppercase;
    margin-bottom: 8px;
}

.bill-amount {
    font-family: 'Orbitron', sans-serif;
    font-size: 24px;
    font-weight: 700;
}

.bill-amount.primary { color: var(--accent); }
.bill-amount.secondary { color: var(--accent2); }
.bill-amount.danger { color: var(--red); }
.bill-amount.warning { color: #ffb347; }

.bill-sub {
    font-size: 10px;
    color: var(--muted);
    margin-top: 6px;
}

.bill-divider {
    height: 1px;
    background: var(--border);
    margin: 20px 0;
}

.bill-breakdown {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: var(--muted);
    margin-bottom: 8px;
}

.bill-breakdown span:last-child {
    color: var(--text);
    font-family: 'Orbitron', sans-serif;
    font-size: 11px;
}

.bill-summary {
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
    grid-column: 1 / -1;
}

.bill-summary h4 {
    font-family: 'Orbitron', sans-serif;
    font-size: 11px;
    letter-spacing: 2px;
    color: var(--accent);
    margin-bottom: 16px;
}

/* ===== FOOTER ===== */
.footer {
    margin-top: 50px;
    padding: 20px 40px;
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 11px;
    color: var(--muted);
    font-family: 'Exo 2', sans-serif;
}

.footer-brand {
    font-family: 'Orbitron', sans-serif;
    font-size: 10px;
    color: rgba(0,221,180,0.4);
    letter-spacing: 2px;
}

@media(max-width: 600px) {
    header { flex-direction: column; gap: 12px; text-align: center; }
    .quick-stats { grid-template-columns: 1fr 1fr; max-width: 100%; }
    .footer { flex-direction: column; gap: 8px; }
}

/* ===== AI RECOMMENDATIONS ===== */
.ai-header-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
}

.health-index-pill {
    display: flex;
    align-items: center;
    gap: 14px;
    background: var(--panel);
    border: 1px solid var(--border);
    border-radius: 50px;
    padding: 10px 22px 10px 14px;
}

.health-ring {
    width: 52px; height: 52px;
    border-radius: 50%;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.health-ring svg {
    position: absolute; inset: 0;
    width: 100%; height: 100%;
    transform: rotate(-90deg);
}

.health-ring-val {
    font-family: 'Orbitron', sans-serif;
    font-size: 13px;
    font-weight: 700;
    z-index: 1;
}

.health-meta { line-height: 1.4; }
.health-title {
    font-size: 10px;
    color: var(--muted);
    letter-spacing: 2px;
    text-transform: uppercase;
}
.health-label {
    font-family: 'Orbitron', sans-serif;
    font-size: 14px;
    font-weight: 700;
    color: var(--accent);
}

/* AI badge (powered by label) */
.ai-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: linear-gradient(135deg, rgba(0,170,255,0.12), rgba(0,221,180,0.1));
    border: 1px solid rgba(0,221,180,0.25);
    border-radius: 20px;
    padding: 5px 14px;
    font-size: 10px;
    letter-spacing: 1.5px;
    color: var(--accent);
    font-family: 'Orbitron', sans-serif;
}

.ai-pulse {
    width: 7px; height: 7px;
    background: var(--accent);
    border-radius: 50%;
    animation: blink 2s infinite;
    box-shadow: 0 0 6px var(--accent);
}

/* Recommendation cards grid */
.rec-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 18px;
}

.rec-card {
    background: var(--panel);
    border-radius: 16px;
    padding: 22px;
    border: 1px solid var(--border);
    position: relative;
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.3s;
}

.rec-card:hover {
    transform: translateY(-3px);
}

/* Severity left accent bar */
.rec-card::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 4px;
    border-radius: 16px 0 0 16px;
}

.sev-CRITICAL::before  { background: #ff4757; box-shadow: 0 0 12px rgba(255,71,87,0.5); }
.sev-WARNING::before   { background: #ffb347; box-shadow: 0 0 12px rgba(255,179,71,0.4); }
.sev-NOTICE::before    { background: #00aaff; box-shadow: 0 0 12px rgba(0,170,255,0.4); }
.sev-SAFE::before,
.sev-GOOD::before,
.sev-STABLE::before,
.sev-OPTIMAL::before   { background: #2ed573; box-shadow: 0 0 12px rgba(46,213,115,0.3); }
.sev-SAVING_AVAILABLE::before { background: #ffb347; box-shadow: 0 0 12px rgba(255,179,71,0.4); }

/* Glow tint on critical */
.sev-CRITICAL { border-color: rgba(255,71,87,0.3); background: rgba(255,71,87,0.04); }
.sev-CRITICAL:hover { box-shadow: 0 8px 30px rgba(255,71,87,0.15); }
.sev-WARNING  { border-color: rgba(255,179,71,0.25); }
.sev-WARNING:hover  { box-shadow: 0 8px 30px rgba(255,179,71,0.12); }

/* Card header row */
.rec-card-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 16px;
}

.rec-icon-title {
    display: flex;
    align-items: center;
    gap: 10px;
}

.rec-icon {
    font-size: 22px;
    line-height: 1;
}

.rec-cat {
    font-family: 'Orbitron', sans-serif;
    font-size: 10px;
    letter-spacing: 2px;
    color: var(--muted);
    text-transform: uppercase;
    margin-bottom: 3px;
}

/* Severity badge */
.sev-badge {
    font-family: 'Orbitron', sans-serif;
    font-size: 9px;
    letter-spacing: 1px;
    padding: 4px 10px;
    border-radius: 20px;
    flex-shrink: 0;
    font-weight: 700;
    white-space: nowrap;
}

.sev-badge-CRITICAL { background: rgba(255,71,87,0.2);   color: #ff4757; border: 1px solid rgba(255,71,87,0.4);   animation: blink 1s infinite; }
.sev-badge-WARNING  { background: rgba(255,179,71,0.2);  color: #ffb347; border: 1px solid rgba(255,179,71,0.35); }
.sev-badge-NOTICE   { background: rgba(0,170,255,0.15);  color: #00aaff; border: 1px solid rgba(0,170,255,0.3);   }
.sev-badge-SAFE,
.sev-badge-GOOD,
.sev-badge-STABLE,
.sev-badge-OPTIMAL  { background: rgba(46,213,115,0.15); color: #2ed573; border: 1px solid rgba(46,213,115,0.3);  }
.sev-badge-SAVING_AVAILABLE { background: rgba(255,179,71,0.2); color: #ffb347; border: 1px solid rgba(255,179,71,0.35); }

/* Issue list */
.rec-issues {
    list-style: none;
    margin-bottom: 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.rec-issues li {
    font-size: 12px;
    color: rgba(232,244,240,0.78);
    line-height: 1.55;
    padding-left: 16px;
    position: relative;
}

.rec-issues li::before {
    content: '›';
    position: absolute;
    left: 0;
    color: var(--accent);
    font-size: 14px;
    line-height: 1.3;
}

/* Action box */
.rec-action {
    background: rgba(0,221,180,0.06);
    border: 1px solid rgba(0,221,180,0.15);
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 11px;
    color: var(--accent);
    font-family: 'Exo 2', sans-serif;
    line-height: 1.5;
}

.rec-action-label {
    font-family: 'Orbitron', sans-serif;
    font-size: 8px;
    letter-spacing: 2px;
    color: var(--muted);
    margin-bottom: 4px;
    text-transform: uppercase;
}

.sev-CRITICAL .rec-action { background: rgba(255,71,87,0.07); border-color: rgba(255,71,87,0.2); color: #ff8a94; }
.sev-WARNING  .rec-action { background: rgba(255,179,71,0.07); border-color: rgba(255,179,71,0.2); color: #ffd08a; }

/* Efficiency mini bar (for cost card) */
.efficiency-bar-wrap {
    margin-top: 12px;
}
.efficiency-label-row {
    display: flex;
    justify-content: space-between;
    font-size: 10px;
    color: var(--muted);
    margin-bottom: 5px;
    font-family: 'Orbitron', sans-serif;
}
.efficiency-track {
    height: 6px;
    background: rgba(255,255,255,0.06);
    border-radius: 3px;
    overflow: hidden;
}
.efficiency-fill {
    height: 100%;
    border-radius: 3px;
    background: linear-gradient(to right, #ff4757, #ffb347, #2ed573);
    transition: width 1.2s ease;
}
</style>
</head>

<body>
<div class="page-wrap">

<!-- HEADER -->
<header>
    <div>
        <div class="logo">💧 AQUA<span>MONITOR</span></div>
        <div style="font-size:11px;color:var(--muted);margin-top:4px;font-family:'Exo 2',sans-serif;">Smart Water Management System</div>
    </div>
    <div class="header-meta">
        <div>Last Updated: 2026-05-14 19:04:19</div>
        <div class="live-badge"><span class="live-dot"></span> LIVE · AUTO REFRESH 10s</div>
    </div>
</header>

<!-- SECTION: TANK + QUICK STATS -->
<div class="module-heading" style="--mod-accent:#00ddb4;">
    <div class="module-num">MODULE 01</div>
    <div class="module-title-text">💧 Water Level Monitor</div>
</div>
<div class="section-title">⟡ Tank &amp; Sensor Overview</div>

<div class="top-section">
    <div class="tank-block">
        <div class="tank-container">
            <div class="water">
                <div class="water-pct-label">0%</div>
            </div>
                        <div class="tick" style="bottom:75%;"><span style="position:absolute;right:18px;font-size:9px;color:rgba(255,255,255,0.3)">75</span></div>
                        <div class="tick" style="bottom:50%;"><span style="position:absolute;right:18px;font-size:9px;color:rgba(255,255,255,0.3)">50</span></div>
                        <div class="tick" style="bottom:25%;"><span style="position:absolute;right:18px;font-size:9px;color:rgba(255,255,255,0.3)">25</span></div>
                    </div>
        <div class="tank-label">WATER LEVEL</div>
    </div>

    <div class="quick-stats">
        <div class="stat-card">
            <div class="stat-label">🌡 Temperature</div>
            <div class="stat-value">-127</div>
            <div class="stat-unit">degrees Celsius</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">💧 Turbidity</div>
            <div class="stat-value">0</div>
            <div class="stat-unit">NTU</div>
            <div class="stat-quality">Crystal Clear</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">🧪 TDS</div>
            <div class="stat-value">0</div>
            <div class="stat-unit">ppm</div>
            <div class="stat-quality">Excellent</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">🚰 Total Flow</div>
            <div class="stat-value">0</div>
            <div class="stat-unit">L/min combined</div>
        </div>
    </div>
</div>

<!-- SECTION: GAUGES -->
<div class="module-heading" style="--mod-accent:#00aaff; margin-top:52px;">
    <div class="module-num">MODULE 02</div>
    <div class="module-title-text">🧪 Water Quality Analysis</div>
</div>
<div class="section-title">⟡ Sensor Gauges</div>

<div class="container">
    <div class="gauge-wrapper">
        <h3>🌡 Temperature</h3>
        <div class="gauge" style="--value: -127;">
            <span>-127 °C</span>
        </div>
    </div>
    <div class="gauge-wrapper">
        <h3>💧 Turbidity</h3>
        <div class="gauge" style="--value: 0;">
            <span>0</span>
        </div>
    </div>
    <div class="gauge-wrapper">
        <h3>🧪 TDS</h3>
        <div class="gauge" style="--value: 0;">
            <span>0</span>
        </div>
    </div>
    <div class="gauge-wrapper">
        <h3>🚰 Flow 1</h3>
        <div class="gauge" style="--value: 0;">
            <span>0 L/m</span>
        </div>
    </div>
    <div class="gauge-wrapper">
        <h3>🚰 Flow 2</h3>
        <div class="gauge" style="--value: 0;">
            <span>0 L/m</span>
        </div>
    </div>
</div>

<!-- SECTION: LEAK STATUS -->
<div class="module-heading" style="--mod-accent:#ff4757; margin-top:52px;">
    <div class="module-num">MODULE 04</div>
    <div class="module-title-text">🔍 Leakage Detection</div>
</div>
<div class="section-title">⟡ Leak Detection</div>

<div class="container">
    <div class="leak-box leak-yes">
        ⚠️        Pipe 1: Water Leak Detected    </div>
    <div class="leak-box leak-yes">
        ⚠️        Pipe 2: Water Leak Detected    </div>
</div>

<!-- ======================================================= -->
<!-- NEW SECTION: PIPE SIMULATION -->
<!-- ======================================================= -->
<div class="section-title">⟡ Pipe Flow Simulation</div>

<div class="panel pipe-sim">
    <div class="pipe-system">

        <!-- PIPE 1 -->
        <div class="pipe-row">
            <div class="pipe-label">PIPE 1</div>
            <div class="pipe-track">
                                <div class="pipe-flow leak-active"
                     style="width: 8%">
                    0 L/min
                </div>

                                <!-- Crack mark on pipe at ~45% along -->
                <div class="pipe-crack" style="left: calc(45% - 11px);">
                    <svg viewBox="0 0 22 34" xmlns="http://www.w3.org/2000/svg">
                        <polyline class="crack-line" points="11,0 7,10 13,14 6,24 11,34"/>
                        <polyline class="crack-line" style="animation-delay:0.3s" points="11,8 15,14 9,18"/>
                    </svg>
                </div>
                <!-- Drip zone below pipe at crack point -->
                <div class="drip-zone" style="left: calc(45% - 7px); width: 30px;">
                    <div class="drip"       style="left:4px;  --dur:1.3s; --delay:0.0s;"></div>
                    <div class="drip"       style="left:10px; --dur:1.6s; --delay:0.5s;"></div>
                    <div class="drip"       style="left:1px;  --dur:1.1s; --delay:0.9s;"></div>
                    <div class="drip-splash" style="left:0px;  --dur:1.3s; --delay:0.0s;"></div>
                    <div class="drip-splash" style="left:6px;  --dur:1.6s; --delay:0.5s;"></div>
                    <div class="drip-splash" style="left:-3px; --dur:1.1s; --delay:0.9s;"></div>
                </div>
                            </div>
            <div class="pipe-meta">0 L/min</div>
            <div class="pipe-status-badge badge-leak">
                🔴 LEAK            </div>
        </div>

        <!-- PIPE 2 -->
        <div class="pipe-row">
            <div class="pipe-label">PIPE 2</div>
            <div class="pipe-track">
                                <div class="pipe-flow leak-active"
                     style="width: 8%">
                    0 L/min
                </div>

                                <!-- Crack mark at ~55% -->
                <div class="pipe-crack" style="left: calc(55% - 11px);">
                    <svg viewBox="0 0 22 34" xmlns="http://www.w3.org/2000/svg">
                        <polyline class="crack-line" points="11,0 7,10 13,14 6,24 11,34"/>
                        <polyline class="crack-line" style="animation-delay:0.2s" points="11,8 15,14 9,18"/>
                    </svg>
                </div>
                <!-- Drip zone -->
                <div class="drip-zone" style="left: calc(55% - 7px); width: 30px;">
                    <div class="drip"        style="left:5px;  --dur:1.5s; --delay:0.0s;"></div>
                    <div class="drip"        style="left:11px; --dur:1.2s; --delay:0.6s;"></div>
                    <div class="drip"        style="left:2px;  --dur:1.8s; --delay:1.1s;"></div>
                    <div class="drip-splash" style="left:1px;  --dur:1.5s; --delay:0.0s;"></div>
                    <div class="drip-splash" style="left:7px;  --dur:1.2s; --delay:0.6s;"></div>
                    <div class="drip-splash" style="left:-2px; --dur:1.8s; --delay:1.1s;"></div>
                </div>
                            </div>
            <div class="pipe-meta">0 L/min</div>
            <div class="pipe-status-badge badge-leak">
                🔴 LEAK            </div>
        </div>

                <div style="margin-top:8px;padding:14px 18px;background:rgba(255,71,87,0.08);border:1px solid rgba(255,71,87,0.25);border-radius:10px;font-size:12px;color:var(--red);font-family:'Exo 2',sans-serif;">
            ⚠️ Estimated leak waste: <strong>30 L/min</strong>
            · Daily loss: <strong>43200 L</strong>
            · Cost impact: <strong>₹2160/day</strong>
        </div>
            </div>
</div>

<!-- ======================================================= -->
<!-- NEW SECTION: USAGE ANALYSIS -->
<!-- ======================================================= -->
<div class="module-heading" style="--mod-accent:#ffb347; margin-top:52px;">
    <div class="module-num">MODULE 03</div>
    <div class="module-title-text">📊 Usage Analysis &amp; Billing</div>
</div>
<div class="section-title">⟡ Usage Analysis</div>

<div class="usage-grid">

    <!-- Flow Comparison Card -->
    <div class="usage-card">
        <h4>📊 Flow Rate Comparison</h4>
        <div class="flow-compare">
            <div class="flow-bar-row">
                <div class="flow-bar-label">PIPE 1</div>
                <div class="flow-bar-track">
                    <div class="flow-bar-fill fill-1" style="width: 0%"></div>
                </div>
                <div class="flow-bar-val">0 L/min</div>
            </div>
            <div class="flow-bar-row">
                <div class="flow-bar-label">PIPE 2</div>
                <div class="flow-bar-track">
                    <div class="flow-bar-fill fill-2" style="width: 0%"></div>
                </div>
                <div class="flow-bar-val">0 L/min</div>
            </div>
            <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border);display:flex;justify-content:space-between;font-size:11px;color:var(--muted);">
                <span>Daily Estimated</span>
                <span style="font-family:'Orbitron',sans-serif;color:var(--accent);font-size:12px;">0 L/day</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--muted);">
                <span>Monthly Estimated</span>
                <span style="font-family:'Orbitron',sans-serif;color:var(--accent2);font-size:12px;">0 L/month</span>
            </div>
        </div>
    </div>

    <!-- Water Quality Card -->
    <div class="usage-card">
        <h4>🧬 Water Quality Index</h4>
        <div class="quality-row">
                        <div class="q-item">
                <div class="q-label">TDS</div>
                <div class="q-ring">
                    <svg viewBox="0 0 70 70">
                        <circle cx="35" cy="35" r="32" stroke="rgba(255,255,255,0.06)" />
                        <circle cx="35" cy="35" r="32"
                            stroke="url(#gTDS)"
                            stroke-dasharray="201.1 201.1"
                            stroke-dashoffset="0" />
                        <defs>
                            <linearGradient id="gTDS" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#00ddb4"/>
                                <stop offset="100%" stop-color="#0099dd"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <div class="q-inner">100</div>
                </div>
                <div class="q-status">Excellent</div>
            </div>
                        <div class="q-item">
                <div class="q-label">Turb.</div>
                <div class="q-ring">
                    <svg viewBox="0 0 70 70">
                        <circle cx="35" cy="35" r="32" stroke="rgba(255,255,255,0.06)" />
                        <circle cx="35" cy="35" r="32"
                            stroke="url(#gTurb.)"
                            stroke-dasharray="201.1 201.1"
                            stroke-dashoffset="0" />
                        <defs>
                            <linearGradient id="gTurb." x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#00aaff"/>
                                <stop offset="100%" stop-color="#0044cc"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <div class="q-inner">100</div>
                </div>
                <div class="q-status">Crystal Clear</div>
            </div>
                        <div class="q-item">
                <div class="q-label">Temp</div>
                <div class="q-ring">
                    <svg viewBox="0 0 70 70">
                        <circle cx="35" cy="35" r="32" stroke="rgba(255,255,255,0.06)" />
                        <circle cx="35" cy="35" r="32"
                            stroke="url(#gTemp)"
                            stroke-dasharray="0 201.1"
                            stroke-dashoffset="0" />
                        <defs>
                            <linearGradient id="gTemp" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#ffb347"/>
                                <stop offset="100%" stop-color="#ff6b00"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <div class="q-inner">0</div>
                </div>
                <div class="q-status">Optimal</div>
            </div>
                    </div>
    </div>

    <!-- Historical Trend -->
    <div class="usage-card" style="grid-column: 1 / -1;">
        <h4>📈 Recent Flow History (Last 7 Records)</h4>
                <div class="bar-chart">
                        <div class="bar-col">
                <div style="font-size:9px;color:var(--muted);font-family:'Orbitron',sans-serif;margin-bottom:4px;">0</div>
                <div class="bar" style="height: 0%"></div>
                <div class="bar-tick">R1</div>
            </div>
                        <div class="bar-col">
                <div style="font-size:9px;color:var(--muted);font-family:'Orbitron',sans-serif;margin-bottom:4px;">0</div>
                <div class="bar" style="height: 0%"></div>
                <div class="bar-tick">R2</div>
            </div>
                        <div class="bar-col">
                <div style="font-size:9px;color:var(--muted);font-family:'Orbitron',sans-serif;margin-bottom:4px;">0</div>
                <div class="bar" style="height: 0%"></div>
                <div class="bar-tick">R3</div>
            </div>
                        <div class="bar-col">
                <div style="font-size:9px;color:var(--muted);font-family:'Orbitron',sans-serif;margin-bottom:4px;">0</div>
                <div class="bar" style="height: 0%"></div>
                <div class="bar-tick">R4</div>
            </div>
                        <div class="bar-col">
                <div style="font-size:9px;color:var(--muted);font-family:'Orbitron',sans-serif;margin-bottom:4px;">0</div>
                <div class="bar" style="height: 0%"></div>
                <div class="bar-tick">R5</div>
            </div>
                        <div class="bar-col">
                <div style="font-size:9px;color:var(--muted);font-family:'Orbitron',sans-serif;margin-bottom:4px;">0</div>
                <div class="bar" style="height: 0%"></div>
                <div class="bar-tick">R6</div>
            </div>
                        <div class="bar-col">
                <div style="font-size:9px;color:var(--muted);font-family:'Orbitron',sans-serif;margin-bottom:4px;">0</div>
                <div class="bar" style="height: 0%"></div>
                <div class="bar-tick">R7</div>
            </div>
                    </div>
        <div style="margin-top:10px;font-size:10px;color:var(--muted);">Combined flow rate (L/min) across recent readings · R7 = most recent</div>
    </div>

</div>

<!-- ======================================================= -->
<!-- NEW SECTION: BILLING -->
<!-- ======================================================= -->
<div class="section-title">⟡ Billing &amp; Cost Estimate</div>

<div class="billing-grid">

    <div class="bill-card">
        <div class="bill-icon">💧</div>
        <div class="bill-title">Daily Usage</div>
        <div class="bill-amount primary">0 L</div>
        <div class="bill-sub">≈ 0 m³ / day</div>
    </div>

    <div class="bill-card">
        <div class="bill-icon">📅</div>
        <div class="bill-title">Monthly Usage</div>
        <div class="bill-amount secondary">0 L</div>
        <div class="bill-sub">≈ 0 m³ / month</div>
    </div>

    <div class="bill-card">
        <div class="bill-icon">🏷️</div>
        <div class="bill-title">Daily Bill</div>
        <div class="bill-amount primary">₹0.00</div>
        <div class="bill-sub">@ ₹0.05 per litre</div>
    </div>

    <div class="bill-card">
        <div class="bill-icon">📋</div>
        <div class="bill-title">Monthly Bill</div>
        <div class="bill-amount secondary">₹0.00</div>
        <div class="bill-sub">Projected estimate</div>
    </div>

        <div class="bill-card" style="border-color: rgba(255,71,87,0.35);">
        <div class="bill-icon">🚨</div>
        <div class="bill-title">Leak Daily Cost</div>
        <div class="bill-amount danger">₹2,160.00</div>
        <div class="bill-sub">30 L/min wasted</div>
    </div>

    <div class="bill-card" style="border-color: rgba(255,71,87,0.35);">
        <div class="bill-icon">📉</div>
        <div class="bill-title">Leak Monthly Loss</div>
        <div class="bill-amount danger">₹64,800.00</div>
        <div class="bill-sub">Fix leaks to save this</div>
    </div>
    
    <div class="bill-summary">
        <h4>💰 Billing Breakdown</h4>
        <div class="bill-breakdown"><span>Water rate</span><span>₹0.05/L</span></div>
        <div class="bill-breakdown"><span>Current flow (combined)</span><span>0 L/min</span></div>
        <div class="bill-breakdown"><span>Hourly consumption</span><span>0 L/hr</span></div>
        <div class="bill-breakdown"><span>Daily consumption</span><span>0 L</span></div>
        <div class="bill-divider"></div>
        <div class="bill-breakdown" style="font-size:13px;">
            <span style="color:var(--text);font-weight:600;">Estimated Monthly Total</span>
            <span style="color:var(--accent);font-family:'Orbitron',sans-serif;font-size:15px;">₹64,800.00</span>
        </div>
                <div style="margin-top:12px;padding:10px 14px;background:rgba(255,71,87,0.08);border-radius:8px;font-size:11px;color:var(--red);">
            ⚠️ Includes ₹64,800.00 monthly leak waste. Repair leaks to reduce bill.
        </div>
            </div>

</div>

<!-- ======================================================= -->
<!-- AI RECOMMENDATION ENGINE -->
<!-- ======================================================= -->
<div class="module-heading" style="--mod-accent:#c084fc; margin-top:52px;">
    <div class="module-num">MODULE 05</div>
    <div class="module-title-text">🤖 AI Recommendation System</div>
</div>
<div class="section-title">⟡ AI Recommendations</div>


<div class="ai-header-row">
    <div class="health-index-pill">
        <div class="health-ring">
            <svg viewBox="0 0 52 52">
                <circle cx="26" cy="26" r="22" stroke="rgba(255,255,255,0.07)" stroke-width="5" fill="none"/>
                <circle cx="26" cy="26" r="22"
                    stroke="#ffb347"
                    stroke-width="5" fill="none"
                    stroke-linecap="round"
                    stroke-dasharray="70.5 138.2"
                    style="filter:drop-shadow(0 0 5px #ffb347)"/>
            </svg>
            <div class="health-ring-val" style="color:#ffb347">51</div>
        </div>
        <div class="health-meta">
            <div class="health-title">System Health Index</div>
            <div class="health-label" style="color:#ffb347">Fair</div>
        </div>
    </div>
    <div class="ai-badge">
        <span class="ai-pulse"></span>
        AI ENGINE · LIVE ANALYSIS
    </div>
</div>

<div class="rec-grid">
<div class="rec-card sev-NOTICE">
    <div class="rec-card-head">
        <div class="rec-icon-title">
            <div class="rec-icon">🧬</div>
            <div>
                <div class="rec-cat">DRINKING SAFETY</div>
            </div>
        </div>
        <div class="sev-badge sev-badge-NOTICE">🔵 NOTICE</div>
    </div>

    <ul class="rec-issues">
                <li>Water temp -127°C — near freezing. Check pipe insulation immediately.</li>
            </ul>

    
    <div class="rec-action">
        <div class="rec-action-label">Recommended Action</div>
        Install or service filtration system. Avoid direct consumption until parameters normalise.    </div>
</div>
<div class="rec-card sev-CRITICAL">
    <div class="rec-card-head">
        <div class="rec-icon-title">
            <div class="rec-icon">🔧</div>
            <div>
                <div class="rec-cat">MAINTENANCE & REPAIR</div>
            </div>
        </div>
        <div class="sev-badge sev-badge-CRITICAL">🔴 CRITICAL</div>
    </div>

    <ul class="rec-issues">
                <li>Pipe 1 &amp; Pipe 2 active leak detected. Immediate pipe inspection and repair required.</li>
                <li>Pipe 1 shows zero flow. Check for full blockage, closed valve, or pump failure.</li>
                <li>Tank critically low at 0%. Stop pump NOW to prevent dry-run damage.</li>
            </ul>

    
    <div class="rec-action">
        <div class="rec-action-label">Recommended Action</div>
        Urgent: Dispatch maintenance crew. Isolate affected section if necessary.    </div>
</div>
<div class="rec-card sev-STABLE">
    <div class="rec-card-head">
        <div class="rec-icon-title">
            <div class="rec-icon">📡</div>
            <div>
                <div class="rec-cat">PREDICTED FAILURE</div>
            </div>
        </div>
        <div class="sev-badge sev-badge-STABLE">🟢 STABLE</div>
    </div>

    <ul class="rec-issues">
                <li>No anomalies detected in trend data across last 7 readings. System parameters are stable.</li>
            </ul>

    
    <div class="rec-action">
        <div class="rec-action-label">Recommended Action</div>
        Continue normal operations. Predictive model shows stable trajectory.    </div>
</div>
<div class="rec-card sev-SAVING_AVAILABLE">
    <div class="rec-card-head">
        <div class="rec-icon-title">
            <div class="rec-icon">💰</div>
            <div>
                <div class="rec-cat">COST SAVING TIPS</div>
            </div>
        </div>
        <div class="sev-badge sev-badge-SAVING_AVAILABLE">🟡 SAVINGS AVAILABLE</div>
    </div>

    <ul class="rec-issues">
                <li>Active leak wastes ~43200 L/day. Repairing saves ₹64800/month directly.</li>
            </ul>

        <div class="efficiency-bar-wrap">
        <div class="efficiency-label-row">
            <span>Flow Efficiency</span>
            <span>60%</span>
        </div>
        <div class="efficiency-track">
            <div class="efficiency-fill" style="width:60%"></div>
        </div>
    </div>
    
    <div class="rec-action">
        <div class="rec-action-label">Recommended Action</div>
        Implement fixes above. Estimated monthly savings: ₹64800+    </div>
</div>
</div>

<!-- FOOTER -->
<div class="footer">
    <div>Last Updated: 2026-05-14 19:04:19 · Auto Refresh Every 10 Seconds</div>
    <div class="footer-brand">AQUAMONITOR v2.0 · SMART WATER MANAGEMENT</div>
</div>

</div><!-- /page-wrap -->
</body>
</html>

