class Firework {
    constructor(x, y, numberSparks) {
        this.reset(x,y);
        this.lifecycle = 0;

        this.sparks = [];
        for (let i = 0; i < numberSparks; i++) {
            const spark = {
                vx: Math.random() * 5 + .5,
                vy: Math.random() * 5 + .5,
                weight: Math.random() * .3 + .03,
                red: Math.floor(Math.random() * 8),
                green: Math.floor(Math.random() * 4),
                blue: Math.floor(Math.random() * 2)
            };

            if (Math.random() > .5) {
                spark.vx = -spark.vx;
            }
            if (Math.random() > .5) {
                spark.vy = -spark.vy;
            }
            this.sparks.push(spark);
        }
    }

    reset(x, y) {
        this.x = x;
        this.y = y;
        this.phase = 'fly';
        this.age = 0;
    }

    destroy() {
        this.x = -1000;
        this.y = -1000;
        this.phase = 'destroyed';
    }

    exploding() {
        return this.phase === 'explode';
    }

    flying() {
        return this.phase === 'fly';
    }

    explode() {
        this.phase = 'explode';
    }
}

class Fireworks {
    constructor(canvasElementId, repeat) {
        this.canvas = document.getElementById(canvasElementId);
        this.canvas.width = window.innerWidth;
        this.canvas.height = window.innerHeight
        this.context = this.canvas.getContext('2d');

        this.repeat = repeat;
        this.fireworks = this.createFireworks(10);
    }

    createFirework(numberSparks) {
        const x = Math.floor(Math.random() * this.canvas.width);
        const y = this.canvas.height + Math.random() * 400;

        return new Firework(x, y, numberSparks);
    }

    createFireworks(numberFireworks) {
        const fireworks = [];
        for (let i = 0; i <  numberFireworks; i++) {
            const firework = this.createFirework(50);
            fireworks.push(firework);
        }

        return fireworks;
    }

    clearCanvas() {
        this.context.clearRect(0, 0, this.canvas.width, this.canvas.height);
    }

    requestExplode() {
        if (this.fireworks.length !== 0) {
            window.requestAnimationFrame(() => {
                this.explode();
            });
        } else {
            if (this.onDone) {
                this.onDone();
            }
            this.clearCanvas();
            this.canvas.remove();
        }
    }

    explode() {
        this.clearCanvas();

        const toDelete = [];
        for(let index = 0; index < this.fireworks.length; index++) {
            const firework = this.fireworks[index];

            if (firework.exploding()) {
                firework.sparks.forEach((spark) => {
                    for (let i = 0; i < 10; i++) {
                        let trailAge = firework.age + i;
                        let x = firework.x + spark.vx * trailAge;
                        let y = firework.y + spark.vy * trailAge + spark.weight * trailAge * spark.weight * trailAge;
                        let fade = i * 20 - firework.age * 2;
                        let r = Math.floor(spark.red * fade);
                        let g = Math.floor(spark.green * fade);
                        let b = Math.floor(spark.blue * fade);
                        this.context.beginPath();
                        this.context.fillStyle = 'rgba(' + r + ',' + g + ',' + b + ',1)';
                        this.context.rect(x, y, 4, 4);
                        this.context.fill();
                    }
                });
                firework.age++;
                if (firework.age > 150 && Math.random() < .05) {
                    firework.lifecycle++;
                    if (firework.lifecycle >= this.repeat) {
                        toDelete.push(index);
                    } else {
                        const x = Math.floor(Math.random() * this.canvas.width);
                        const y = this.canvas.height + Math.random() * 400;
                        firework.reset(x,y);
                    }
                }
            } else {
                firework.y = firework.y - 10;
                for (let spark = 0; spark < 15; spark++) {
                    this.context.beginPath();
                    this.context.fillStyle = 'rgba(' + index * 50 + ',' + spark * 17 + ',0,1)';
                    this.context.rect(firework.x + Math.random() * spark - spark / 2, firework.y + spark * 4, 4, 4);
                    this.context.fill();
                }
                if (Math.random() < .001 || firework.y < 200) {
                    firework.explode();
                }
            }
        }

        for(const i of toDelete) {
            this.fireworks.splice(i);
        }

        this.requestExplode();
    }
}

// showFireworksForReport display fireworks if the goal has been met, and it has not been shown
// for the given start date before
function showFireworksForReport() {
    const $report = $('.js-report');
    if ($report.length === 0) {
        return;
    }

    const goalMet = $report.data('goalMet');
    if (!goalMet) {
        return;
    }

    const reportName = $report.data('reportName');
    const reportStart = $report.data('reportStart');

    const reportFireworksRaw = window.localStorage.getItem('report-fireworks');
    let reportFireworks = {};
    if (reportFireworksRaw) {
        reportFireworks = JSON.parse(reportFireworksRaw);
    }

    const key = `${reportName}-${reportStart}`;
    if (reportFireworks[key]) {
        return;
    }

    // Display fireworks
    $('.js-goal-met').removeClass('d-none');

    const fireworks = new Fireworks('canvas', 2);
    fireworks.onDone = () => {
        document.getElementById('goal-met').style.opacity = 0;
    }

    setTimeout(() => {
        fireworks.explode();
    }, 1000);


    // Mark fireworks as displayed
    reportFireworks[key] = true;

    window.localStorage.setItem('report-fireworks', JSON.stringify(reportFireworks));
}
