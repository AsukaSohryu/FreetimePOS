@extends('layout.dashboard')

@section('content')
<style>
    /* * {
        margin: 0;
        padding: 0;
    } */

    /* .herta-body {
        background-color: #9d88d3;
        font-family: 'Roboto', sans-serif;
        font-size: 1.5em;
        color: white;
        overflow-x: hidden;
    } */

    .wrapper {
        position: relative;
    }

    .preload {
        position: absolute;
        left: 0;
        top: 0;
        visibility: hidden;
    }

    #content {
        margin: 2vh auto;
        /* width: 80vw; */
    }

    #subtitle-seperator {
        margin-bottom: 10px;
    }

    #counter-container {
        text-align: center;
        font-weight: bold;
        margin: 64px 0;
    }

    #counter-container>p {
        text-shadow: #9d88d3 0 0 10px, #9d88d3 0 0 10px, #9d88d3 0 0 10px, #9d88d3 0 0 10px, #9d88d3 0 0 10px;
    }

    #global-counter {
        color: #574f84;
        font-size: 2em;
    }

    #local-counter {
        color: #574f84;
        font-size: 0.75em;
    }

    #counter-button {
        background-color: #574f84;
        border: none;
        border-radius: 16px;
        color: white;
        padding: 16px 32px;
        text-decoration: none;
        font-size: 1em;
        font-family: 'Roboto', sans-serif;
        font-weight: bold;
        margin-top: 16px;

        position: relative;
        overflow: hidden;
        box-shadow: 6px 7px 40px -4px rgba(0, 0, 0, 0.2);
    }

    #counter-button:hover {
        background-color: #2d2463;
    }

    #counter-button span {
        position: absolute;
        border-radius: 50%;
        background-color: #ffffff50;

        width: 100px;
        height: 100px;
        margin-top: -50px;
        margin-left: -50px;

        animation: ripple 1s;
        opacity: 0;
    }

    @keyframes ripple {
        from {
            opacity: 1;
            transform: scale(0);
        }

        to {
            opacity: 0;
            transform: scale(10);
        }
    }

    @media screen and (max-width: 2240px) {
        .grid-item {
            width: calc(20% - 10px);
        }
    }

    @media screen and (max-width: 1920px) {
        .grid-item {
            width: calc(25% - 10px);
        }
    }

    @media screen and (max-width: 1512px) {
        body {
            font-size: 1.25em;
        }

        #subtitle-seperator {
            margin-top: 3px;
            margin-bottom: 11px;
        }
    }

    @media screen and (max-width: 1280px) {
        .grid-item {
            width: calc(100% / 3 - 10px);
        }
    }

    @media screen and (max-width: 1265px) {
        body {
            font-size: 1em;
        }

        #subtitle-seperator {
            margin-top: 6px;
            margin-bottom: 12px;
        }
    }

    @media screen and (max-width: 854px) {
        .grid-item {
            width: calc(50% - 10px);
        }
    }

    @media screen and (max-width: 510px) {
        h1 {
            font-size: 2.5em;
        }

        h2 {
            font-size: 1.25em;
        }

        #subtitle-seperator {
            margin-top: 8px;
            margin-bottom: 13px;
        }
    }

    @media screen and (max-width: 500px) {
        .grid-item {
            width: calc(100% - 10px);
        }
    }

    @media screen and (max-width: 430px) {
        h1 {
            font-size: 2em;
        }

        #subtitle-seperator {
            margin-top: 10px;
        }
    }
</style>
<div class="container">
    <div class="row">
        <div class="herta-body">
            <main class="wrapper">
                <img src="img/hertaa1.gif" class="preload" />
                <img src="img/hertaa2.gif" class="preload" />
                <div id="content">
                    <h1>Welcome to Freetime Point Of Sales</h1>
                    <hr id="subtitle-seperator" />
                    <h2>
                        If You Are Bored, Squish Me !
                    </h2>
                    <div id="counter-container">
                        <h3>The kuru~ has been squished</h3>
                        <br />
                        <br />
                        <p id="global-counter">0</p>
                        <!-- <p id="local-counter">0</p> -->
                        <br />
                        <br />
                        <p>times</p>
                        <button id="counter-button">
                            Squish the kuru~!
                        </button>
                    </div>
                    <hr />
                    <div id="grid">
                        <noscript>Your browser does not support JavaScript or JavaScript has been
                            disabled.<br />This website relies on JavaScript, so please enable it
                            or use another browser.</noscript>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<script>
    //varible
    const audioList = [
        new Audio("assets/herta/audio/kuruto.mp3"),
        new Audio("assets/herta/audio/kuru1.mp3"),
        new Audio("assets/herta/audio/kuru2.mp3"),
    ];

    for (const audio of audioList) {
        audio.preload = "auto";
    }

    let firstSquish = true;
    //end varible

    const getTimePassed = () => Date.parse(new Date());

    const globalCounter = document.querySelector('#global-counter');
    const localCounter = document.querySelector('#local-counter');
    let globalCount = 0;
    let localCount = localStorage.getItem('count-v2') || 0;
    // stores counts from clicks until 5 seconds have passed without a click
    let heldCount = 0;

    /*
    function getGlobalCount() {
        fetch('https://kuru-kuru-count-api.onrender.com/sync', { method: 'GET'})
            .then((response) => response.json())
            .then((data) => {
                globalCount = data.count;
                // animate counter starting from current value to the updated value
                const startingCount = parseInt(globalCounter.textContent.replace(/,/g, ''));
                (animateCounter = () => {
                    const currentCount = parseInt(globalCounter.textContent.replace(/,/g, ''));
                    const time = (globalCount - startingCount) / 200; // speed
                    if (currentCount < globalCount) {
                        globalCounter.textContent = Math.ceil(currentCount + time).toLocaleString('en-US');
                        setTimeout(animateCounter, 1);
                    } else {
                        globalCounter.textContent = globalCount.toLocaleString('en-US');
                    }
                })()
            })
            .catch((err) => console.error(err));
    }
    // initialize counters
    localCounter.textContent = localCount.toLocaleString('en-US');
    getGlobalCount();

    let prevTime = 0;
    // update global count every 10 seconds when tab is visible
    setInterval(() => {
        if (document.hasFocus() && getTimePassed() - prevTime > 10000) {
            getGlobalCount();
            prevTime = getTimePassed();
        }
    }, 10000);

    function update(e, resetCount=true) {
        // update global count
        const data = {
            count: heldCount,
            e: e // check if request is triggered by event
        };

        fetch('https://kuru-kuru-count-api.onrender.com/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
            .then(() => {
                // update local count
                localStorage.setItem('count-v2', localCount);
                if (resetCount) heldCount = 0;
            })
            .catch((err) => console.error(err));
    }
    */

    let timer;
    //counter button
    const counterButton = document.querySelector('#counter-button');
    counterButton.addEventListener('click', (e) => {
        prevTime = getTimePassed();

        heldCount++;
        localCount++;
        globalCount++;

        if (heldCount === 10) {
            // update on 10 counts
            update(e, false);
            heldCount -= 10;
        } else {
            // update 5 seconds after last click
            clearTimeout(timer);
            timer = setTimeout(() => update(e), 5000);
        }

        // localCounter.textContent = localCount.toLocaleString('en-US');
        globalCounter.textContent = globalCount.toLocaleString('en-US');

        triggerRipple(e);

        playKuru();
        animateHerta();
    });

    function playKuru() {
        let audio;

        if (firstSquish) {
            firstSquish = false;
            audio = audioList[0].cloneNode();
        } else {
            const random = Math.floor(Math.random() * 2) + 1;
            audio = audioList[random].cloneNode();
        }

        audio.play();

        audio.addEventListener("ended", function () {
            this.remove();
        });
    }

    function animateHerta() {
        let id = null;

        const random = Math.floor(Math.random() * 2) + 1;
        const elem = document.createElement("img");
        elem.src = `assets/herta/img/hertaa${random}.gif`;
        elem.style.position = "absolute";
        elem.style.right = "-500px";
        elem.style.top = counterButton.getClientRects()[0].bottom + scrollY - 430 + "px"
        elem.style.zIndex = "-1";
        document.body.appendChild(elem);

        let pos = -500;
        const limit = window.innerWidth + 500;
        clearInterval(id);
        id = setInterval(() => {
            if (pos >= limit) {
                clearInterval(id);
                elem.remove()
            } else {
                pos += 20;
                elem.style.right = pos + 'px';
            }
        }, 12);
    }

    function triggerRipple(e) {
        let ripple = document.createElement("span");
            
        ripple.classList.add("ripple");

        const counter_button = document.getElementById("counter-button");
        counter_button.appendChild(ripple);

        let x = e.clientX - e.target.offsetLeft;
        let y = e.clientY - e.target.offsetTop;

        ripple.style.left = `${x}px`;
        ripple.style.top = `${y}px`;

        setTimeout(() => {
            ripple.remove();
        }, 300);
    }
    //end counter button
</script>
@endsection