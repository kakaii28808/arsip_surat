@extends('layouts.app')

@section('content')

<div class="container-fluid ios-container">

    <h4 class="fw-semibold mb-4 ios-title">Dashboard</h4>

    <!-- CARD -->
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card stat-card ios-card bg-primary text-white animate delay-1">
                <small>Surat Masuk</small>
                <h2 id="masukCount">0</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card ios-card bg-success text-white animate delay-2">
                <small>Surat Keluar</small>
                <h2 id="keluarCount">0</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card ios-card bg-dark text-white animate delay-3">
                <small>Total</small>
                <h2 id="totalCount">0</h2>
            </div>
        </div>

    </div>


    <!-- CHART -->
    <div class="row g-4 mb-4">

        <div class="col-lg-7">
            <div class="card ios-card p-4 animate delay-2">
                <small class="fw-semibold mb-3 d-block">Statistik</small>

                <div class="chart-line">
                    <canvas id="lineChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card ios-card text-center p-4 animate delay-3">

                <small class="fw-semibold mb-3 d-block">Persentase</small>

                <div class="donut-box">
                    <canvas id="pieChart"></canvas>
                    <div class="donut-center" id="donutText"></div>
                </div>

                <div class="d-flex justify-content-center gap-4 mt-3 small">
                    <span class="text-primary">● Masuk</span>
                    <span class="text-danger">● Keluar</span>
                </div>

            </div>
        </div>

    </div>


    <!-- BOTTOM -->
    <div class="row g-4">

        <div class="col-lg-5">
            <div class="card ios-card p-4 animate delay-4">
                <small class="fw-semibold mb-3 d-block">Quick Action</small>

                <div class="d-grid gap-3">
                    <a href="/surat-masuk/create" class="btn btn-primary ios-btn">+ Masuk</a>
                    <a href="/surat-keluar/create" class="btn btn-success ios-btn">+ Keluar</a>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card ios-card p-4 animate delay-5">
                <small class="fw-semibold mb-3 d-block">Aktivitas</small>

                <ul class="mb-0 ios-list">
                    @foreach($aktivitas as $a)
                    <li>{{ $a['text'] }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

    </div>

</div>


<style>

/* CONTAINER */
.ios-container{
    padding:20px 10px;
}

/* BACKGROUND */
body{
    background: linear-gradient(180deg, #f9fafb, #eef2f7);
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
}

/* TITLE */
.ios-title{
    font-weight:600;
    letter-spacing:0.4px;
}

/* CARD */
.ios-card{
    border-radius:20px;
    background: rgba(255,255,255,0.75);
    backdrop-filter: blur(16px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    border: none;
    transition: all 0.3s ease;
}

.ios-card:hover{
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
}

/* STAT */
.stat-card{
    padding:22px;
}

.stat-card h2{
    font-weight:700;
}

/* BUTTON */
.ios-btn{
    border-radius:14px;
    padding:10px;
    font-size:14px;
    transition: all 0.2s ease;
}

.ios-btn:hover{
    transform: scale(0.96);
}

/* CHART */
.chart-line{
    height:300px;
}

/* DONUT */
.donut-box{
    position:relative;
    width:150px;
    height:150px;
    margin:auto;
}

.donut-center{
    position:absolute;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    font-weight:600;
    font-size:20px;
}

/* LIST */
.ios-list li{
    font-size:13px;
    color:#555;
    margin-bottom:6px;
}

/* ANIMATION (IOS SMOOTH) */
.animate{
    opacity:0;
    transform: translateY(20px) scale(0.98);
    animation: iosFade 0.6s ease forwards;
}

.delay-1{ animation-delay:0.1s; }
.delay-2{ animation-delay:0.2s; }
.delay-3{ animation-delay:0.3s; }
.delay-4{ animation-delay:0.4s; }
.delay-5{ animation-delay:0.5s; }

@keyframes iosFade{
    to{
        opacity:1;
        transform: translateY(0) scale(1);
    }
}

</style>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

// COUNTER SMOOTH
function animateValue(id, end){
    let start = 0;
    let duration = 800;
    let startTime = null;

    function animate(currentTime){
        if(!startTime) startTime = currentTime;
        let progress = currentTime - startTime;
        let value = Math.min(progress / duration * end, end);

        document.getElementById(id).innerText = Math.floor(value);

        if(progress < duration){
            requestAnimationFrame(animate);
        }
    }
    requestAnimationFrame(animate);
}

animateValue("masukCount", {{ $masuk }});
animateValue("keluarCount", {{ $keluar }});
animateValue("totalCount", {{ $masuk + $keluar }});


// LINE CHART (lebih clean)
new Chart(document.getElementById('lineChart'), {
    type:'line',
    data:{
        labels:['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'],
        datasets:[
        {
            label:'Masuk',
            data:@json($grafikMasuk),
            borderColor:'#4facfe',
            backgroundColor:'rgba(79,172,254,0.1)',
            fill:true,
            tension:0.4,
            pointRadius:0
        },
        {
            label:'Keluar',
            data:@json($grafikKeluar),
            borderColor:'#ff5e7e',
            backgroundColor:'rgba(255,94,126,0.1)',
            fill:true,
            tension:0.4,
            pointRadius:0
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        plugins:{
            legend:{ display:true }
        },
        scales:{
            x:{ grid:{ display:false }},
            y:{
                beginAtZero:true,
                grid:{ color:"rgba(0,0,0,0.05)" }
            }
        }
    }
});


// DONUT FIX (ga gepeng lagi)
const masuk = {{ $masuk }};
const keluar = {{ $keluar }};
const total = masuk + keluar;

const persen = total ? Math.round((masuk/total)*100) : 0;
document.getElementById('donutText').innerHTML = persen + "%";

new Chart(document.getElementById('pieChart'), {
    type:'doughnut',
    data:{
        datasets:[{
            data:[masuk, keluar],
            backgroundColor:['#4facfe','#ff5e7e'],
            borderWidth:0
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        cutout:'80%'
    }
});

</script>

@endsection