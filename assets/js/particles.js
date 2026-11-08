(function () {
const particleCanvas = document.getElementById('particles');

if (!particleCanvas || typeof particleCanvas.getContext !== 'function' || particleCanvas.dataset.animationInitialized === 'true') {
    return;
}

particleCanvas.dataset.animationInitialized = 'true';

const pctx = particleCanvas.getContext('2d');
particleCanvas.width = window.innerWidth;
particleCanvas.height = window.innerHeight;

let particles=[];

for(let i=0;i<80;i++){

    particles.push({

        x:Math.random()*window.innerWidth,
        y:Math.random()*window.innerHeight,

        dx:(Math.random()-0.5),
        dy:(Math.random()-0.5),

        r:2

    });

}

function animate(){

    pctx.clearRect(
        0,0,
        particleCanvas.width,
        particleCanvas.height
    );

    particles.forEach(p=>{

        p.x+=p.dx;
        p.y+=p.dy;

        if(
            p.x<0 ||
            p.x>window.innerWidth
        ) p.dx*=-1;

        if(
            p.y<0 ||
            p.y>window.innerHeight
        ) p.dy*=-1;

        pctx.beginPath();

        pctx.arc(
            p.x,
            p.y,
            p.r,
            0,
            Math.PI*2
        );

        pctx.fillStyle=
        "#60a5fa";

        pctx.fill();

    });

    requestAnimationFrame(
        animate
    );
}

animate();
})();