const stages = [
    'Cuatro puntos y tres segmentos rectos para fijar el recorrido.',
    'Tres curvas suavizan el recorrido. Las guías punteadas muestran sus puntos de control.',
    'Las marcas sobre la curva representan puntadas y la flecha señala el sentido del recorrido.',
];

const anchors = [[.12, .72], [.36, .32], [.65, .57], [.87, .27]];
const controls = [[.18, .22], [.59, .17], [.78, .72]];
const hero = document.querySelector('#hero-trace');
const lab = document.querySelector('#lab-trace');
const buttons = [...document.querySelectorAll('[data-stage]')];
let stage = 0;

function draw(canvas, version) {
    const { width, height } = canvas.getBoundingClientRect();
    const ratio = window.devicePixelRatio || 1;
    canvas.width = width * ratio;
    canvas.height = height * ratio;
    const pen = canvas.getContext('2d');
    pen.scale(ratio, ratio);
    const points = anchors.map(([x, y]) => [x * width, y * height]);
    const handles = controls.map(([x, y]) => [x * width, y * height]);

    pen.strokeStyle = '#a3b1a4';
    pen.beginPath();
    pen.moveTo(0, height * .82);
    pen.lineTo(width, height * .82);
    pen.moveTo(width * .08, 0);
    pen.lineTo(width * .08, height);
    pen.stroke();

    if (version === 1) {
        pen.setLineDash([4, 5]);
        pen.beginPath();
        handles.forEach(([x, y], i) => {
            pen.moveTo(...points[i]);
            pen.lineTo(x, y);
            pen.lineTo(...points[i + 1]);
        });
        pen.stroke();
        pen.setLineDash([]);
        pen.fillStyle = '#526659';
        handles.forEach(([x, y]) => pen.fillRect(x - 3, y - 3, 6, 6));
    }

    pen.strokeStyle = '#a43129';
    pen.lineWidth = 3;
    pen.lineCap = 'round';
    if (version === 2) pen.setLineDash([3, 7]);
    pen.beginPath();
    pen.moveTo(...points[0]);
    points.slice(1).forEach((point, i) => {
        if (version === 0) pen.lineTo(...point);
        else pen.quadraticCurveTo(...handles[i], ...point);
    });
    pen.stroke();
    pen.setLineDash([]);

    for (const [x, y] of points) {
        pen.beginPath();
        pen.arc(x, y, 5, 0, Math.PI * 2);
        pen.fillStyle = '#f7f5ef';
        pen.fill();
        pen.stroke();
    }

    if (version === 2) {
        const [x, y] = points.at(-1);
        pen.beginPath();
        pen.moveTo(x - 11, y + 2);
        pen.lineTo(x, y);
        pen.lineTo(x + 5, y + 10);
        pen.stroke();
    }
}

buttons.forEach((button) => {
    button.addEventListener('click', () => {
        stage = Number(button.dataset.stage);
        buttons.forEach((option) => option.setAttribute('aria-pressed', option === button));
        document.querySelector('#stage-note').textContent = stages[stage];
        draw(lab, stage);
    });
});

const observer = new ResizeObserver((entries) => {
    for (const { target } of entries) draw(target, target === hero ? 1 : stage);
});
observer.observe(hero);
observer.observe(lab);
