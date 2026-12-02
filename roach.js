const roach = document.createElement('div');
roach.textContent = '🪳';
roach.style.cssText = 'position:fixed;left:0;top:0;font-size:28px;pointer-events:none;z-index:9999';
document.body.appendChild(roach);

let x = Math.random() * innerWidth;
let y = Math.random() * innerHeight;
let angle = Math.random() * Math.PI * 2; // direction of travel (0 = right)
let pause = 0; // frames left to stand still

setInterval(() => {
  if (pause > 0) { pause--; return; }

  if (Math.random() < 0.05) angle += (Math.random() - 0.5) * Math.PI; // turn a bit
  if (Math.random() < 0.01) pause = 30; // stop briefly

  x += Math.cos(angle) * 3;
  y += Math.sin(angle) * 3;

  // Bounce off screen edges
  if (x < 0 || x > innerWidth - 28)  { angle = Math.PI - angle; x = Math.min(Math.max(x, 0), innerWidth - 28); }
  if (y < 0 || y > innerHeight - 28) { angle = -angle; y = Math.min(Math.max(y, 0), innerHeight - 28); }

  // Move it, and rotate it to face the way it's going
  roach.style.transform = `translate(${x}px, ${y}px) rotate(${angle + Math.PI / 2}rad)`;
}, 33);