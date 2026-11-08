(function () {
const canvas = document.getElementById("stars");

if (!canvas || typeof canvas.getContext !== "function" || canvas.dataset.animationInitialized === "true") {
    return;
}

canvas.dataset.animationInitialized = "true";

const ctx = canvas.getContext("2d");
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

let stars=[];

for(let i=0;i<100;i++){
    stars.push({
        x:Math.random()*canvas.width,
        y:Math.random()*canvas.height,
        r:Math.random()*2
    });
}

function draw(){

    ctx.clearRect(
        0,0,
        canvas.width,
        canvas.height
    );

    stars.forEach(s=>{

        ctx.beginPath();

        ctx.arc(
            s.x,
            s.y,
            s.r,
            0,
            Math.PI*2
        );

        ctx.fillStyle="white";
        ctx.fill();

    });

    requestAnimationFrame(draw);
}

draw();

setInterval(()=>{

    let x=Math.random()*canvas.width;

    let y=0;

    let len=150;

    let interval=
    setInterval(()=>{

        ctx.beginPath();

        ctx.moveTo(x,y);

        ctx.lineTo(
            x-len,
            y+len
        );

        ctx.strokeStyle=
        "rgba(255,255,255,.8)";

        ctx.stroke();

        x+=10;
        y+=10;

        if(y>canvas.height){
            clearInterval(interval);
        }

    },20);

},1500);
})();