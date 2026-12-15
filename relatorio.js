// GRÁFICO DE EVOLUÇÃO DA ASSIDUIDADE

const canvas = document.getElementById("attendanceChart");
const ctx = canvas.getContext("2d");

// DADOS DO GRÁFICO

const months = ["Jul", "Ago", "Set", "Out", "Nov", "Dez"];
const attendance = [86, 89, 88, 91, 90, 92.4];
// DESENHAR GRÁFICO

function drawChart() {

    const width = canvas.clientWidth;
    const height = canvas.clientHeight;

    const ratio = window.devicePixelRatio || 1;

    canvas.width = width * ratio;
    canvas.height = height * ratio;

    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);

    ctx.clearRect(0, 0, width, height);

    const padding = {
        top: 15,
        bottom: 35,
        left: 10,
        right: 10
    };

    const chartWidth = width - padding.left - padding.right;

    const chartHeight = height - padding.top - padding.bottom;

    const minValue = 80;
    const maxValue = 100;

    // CALCULAR POSIÇÃO DOS PONTOS

    const points = attendance.map((value, index) => {

        return {
            x: padding.left + (index * chartWidth / (attendance.length - 1)),

            y: padding.top +
                ((maxValue - value) / (maxValue - minValue)) * chartHeight
        };

    });

    // DESENHAR LINHAS HORIZONTAIS

    ctx.strokeStyle = "#e8edf3";
    ctx.lineWidth = 1;

    for (let i = 0; i <= 4; i++) {

        const y = padding.top + (i * chartHeight / 4);

        ctx.beginPath();

        ctx.moveTo(padding.left, y);

        ctx.lineTo(width - padding.right, y);

        ctx.stroke();

    }


    // DESENHAR LINHA DO GRÁFICO

    ctx.beginPath();

    points.forEach((point, index) => {

        if (index === 0) {

            ctx.moveTo(point.x, point.y);

        } else {

            ctx.lineTo(point.x, point.y);

        }

    });

    ctx.strokeStyle = "#0789ed";
    ctx.lineWidth = 2;

    ctx.stroke();


    // DESENHAR OS PONTOS

    points.forEach((point) => {

        ctx.beginPath();

        ctx.arc(point.x, point.y, 3, 0, Math.PI * 2);

        ctx.fillStyle = "#0789ed";

        ctx.fill();

    });


    // MOSTRAR OS MESES

    ctx.fillStyle = "#687586";
    ctx.font = "10px Arial";
    ctx.textAlign = "center";

    months.forEach((month, index) => {

        ctx.fillText(
            month,
            points[index].x,
            height - 17
        );

        ctx.fillText(
            attendance[index] + "%",
            points[index].x,
            height - 4
        );

    });

}
// DESENHAR O GRÁFICO

drawChart();

// REDIMENSIONAR O GRÁFICO

window.addEventListener("resize", drawChart);
// ASSIDUIDADE POR CURSO//

const progressBars = document.querySelectorAll(".progresso-fill");

progressBars.forEach(function (bar) {

    const value = bar.getAttribute("data-value");

    setTimeout(function () {

        bar.style.width = value + "%";

    }, 300);

});