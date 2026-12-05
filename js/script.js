/* =====================================================
   StudyIQ
   script.js
   Part 1 - Sidebar & Quiz Navigation
=====================================================*/

/* ==========================================
   SIDEBAR TOGGLE
========================================== */

document.addEventListener("DOMContentLoaded", function () {

    const toggle = document.getElementById("toggleSidebar");
    const sidebar = document.getElementById("sidebar");
    const main = document.getElementById("main");

    if (!toggle || !sidebar || !main) return;

    toggle.addEventListener("click", function () {

        sidebar.classList.toggle("collapsed");
        main.classList.toggle("expanded");

    });

});

/* ==========================================
   Quiz Navigation
========================================== */

let currentQuestion = 0;

const questions = document.querySelectorAll(".question-card");
const paletteButtons = document.querySelectorAll(".palette-btn");

const prevBtn = document.getElementById("prevBtn");
const nextBtn = document.getElementById("nextBtn");

function showQuestion(index){

    if(questions.length === 0) return;

    questions.forEach((question,i)=>{

        question.style.display = (i===index)
        ? "block"
        : "none";

    });

    paletteButtons.forEach((button,i)=>{

        button.classList.toggle(
            "active-question",
            i===index
        );

    });

    if(prevBtn){

        prevBtn.disabled = (index===0);

    }

    if(nextBtn){

        if(index===questions.length-1){

            nextBtn.innerHTML =
            '<i class="fas fa-check"></i> Finish';

        }else{

            nextBtn.innerHTML =
            'Next <i class="fas fa-arrow-right"></i>';

        }

    }

}

/* First Question */

showQuestion(currentQuestion);

/* ==========================================
   Previous Button
========================================== */

if(prevBtn){

prevBtn.addEventListener("click",function(){

    if(currentQuestion>0){

        currentQuestion--;

        showQuestion(currentQuestion);

    }

});

}

/* ==========================================
   Next Button
========================================== */

if(nextBtn){

nextBtn.addEventListener("click",function(){

    if(currentQuestion<questions.length-1){

        currentQuestion++;

        showQuestion(currentQuestion);

    }

    else{

        const form = document.getElementById("quizForm");
		const timeInput = document.getElementById("time_taken");

		if (timeInput) {
		timeInput.value = (15 * 60) - totalSeconds;
		}

		if (form) {
			form.submit();
		}

    }

});

}

/* ==========================================
   Question Palette
========================================== */

paletteButtons.forEach(function(button){

button.addEventListener("click",function(){

currentQuestion=parseInt(

this.dataset.question

);

showQuestion(currentQuestion);

});

});

/* =====================================================
   StudyIQ
   script.js
   Part 2 - Timer, Progress & Answer Tracking
=====================================================*/

/* ==========================================
   Countdown Timer
========================================== */

const timer = document.getElementById("timer");

let totalSeconds = 15 * 60; // 15 Minutes

if (timer) {

    const countdown = setInterval(function () {

        const minutes = Math.floor(totalSeconds / 60);
        const seconds = totalSeconds % 60;

        timer.textContent =
            String(minutes).padStart(2, "0") +
            ":" +
            String(seconds).padStart(2, "0");

        /* Warning Color */

        if (totalSeconds <= 300) {

            timer.classList.add("timer-warning");

        }

        /* Danger Color */

        if (totalSeconds <= 60) {

            timer.classList.remove("timer-warning");
            timer.classList.add("timer-danger");

        }

        /* Time Over */

        if (totalSeconds <= 0) {

			clearInterval(countdown);

			alert("Time is over! Your quiz will be submitted.");

			const quizForm = document.getElementById("quizForm");
			const timeInput = document.getElementById("time_taken");

			if (timeInput) {
				timeInput.value = (15 * 60) - totalSeconds;
			}

			if (quizForm) {
				quizForm.submit();
			}

			return;

		}

        totalSeconds--;

    }, 1000);

}

/* ==========================================
   Radio Buttons
========================================== */

const radios =
document.querySelectorAll(".question-card input[type='radio']");

/* ==========================================
   Progress Bar
========================================== */

const progressBar =
document.getElementById("progressBar");

const progressText =
document.getElementById("progressText");

function updateProgress() {

    if (questions.length === 0) return;

    let answered = 0;

    questions.forEach(function (question) {

        if (question.querySelector("input[type='radio']:checked")) {

            answered++;

        }

    });

    const percentage =
        Math.round((answered / questions.length) * 100);

    if (progressBar) {

        progressBar.style.width =
            percentage + "%";

    }

    if (progressText) {

        progressText.innerHTML =
            percentage + "% Completed";

    }

}

/* ==========================================
   Palette Status
========================================== */

function updatePalette() {

    questions.forEach(function (question, index) {

        const checked =
            question.querySelector("input[type='radio']:checked");

        if (!paletteButtons[index]) return;

        if (checked) {

            paletteButtons[index].classList.add(
                "answered-question"
            );

            paletteButtons[index].classList.remove(
                "unanswered"
            );

        } else {

            paletteButtons[index].classList.remove(
                "answered-question"
            );

            paletteButtons[index].classList.add(
                "unanswered"
            );

        }

    });

}

/* ==========================================
   Radio Change Events
========================================== */

radios.forEach(function (radio) {

    radio.addEventListener("change", function () {

        updateProgress();

        updatePalette();

    });

});

/* Initial Load */

updateProgress();

updatePalette();

/* ==========================================
   Prevent Multiple Submit
========================================== */

const quizForm =
document.getElementById("quizForm");

if (quizForm) {

    quizForm.addEventListener("submit", function () {

        const submitBtn =
            document.getElementById("submitQuiz");

        if (submitBtn) {

            submitBtn.disabled = true;

            submitBtn.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> Submitting...';

        }

    });

}

/* =====================================================
   StudyIQ
   script.js
   Part 3 - Submit, Report & UI
=====================================================*/

/* ==========================================
   Quiz Submit
========================================== */

const submitBtn = document.getElementById("submitQuiz");

if (submitBtn) {

    submitBtn.addEventListener("click", function (e) {

        e.preventDefault();

        const confirmSubmit = confirm(
            "Are you sure you want to submit your quiz?"
        );

        if (!confirmSubmit) {
            return;
        }

        submitBtn.disabled = true;

        submitBtn.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Submitting...';

        const form = document.getElementById("quizForm");

        if (form) {

			const timeInput = document.getElementById("time_taken");

			if (timeInput) {
				timeInput.value = (15 * 60) - totalSeconds;
				console.log("Time Sent:", timeInput.value);
			}

			form.submit();

		}

    });

}

/* ==========================================
   Delete Report Confirmation
========================================== */

document.querySelectorAll(".delete-btn").forEach(function(btn){

    btn.addEventListener("click",function(e){

        if(!confirm("Delete this report permanently?")){

            e.preventDefault();

        }

    });

});

/* ==========================================
   Scroll To Top
========================================== */

const scrollTopBtn =
document.getElementById("scrollTop");

if(scrollTopBtn){

window.addEventListener("scroll",function(){

    if(window.scrollY>300){

        scrollTopBtn.style.display="flex";

    }

    else{

        scrollTopBtn.style.display="none";

    }

});

scrollTopBtn.addEventListener("click",function(){

window.scrollTo({

top:0,

behavior:"smooth"

});

});

}

/* ==========================================
   Fade Animation
========================================== */

document.addEventListener("DOMContentLoaded",function(){

document.querySelectorAll(".fade")

.forEach(function(card,index){

card.style.opacity="0";

card.style.transform="translateY(20px)";

setTimeout(function(){

card.style.transition=".5s";

card.style.opacity="1";

card.style.transform="translateY(0)";

},index*120);

});

});

/* ==========================================
   Character Counter
========================================== */

const studyText =
document.getElementById("study_text");

const charCount =
document.getElementById("charCount");

if(studyText && charCount){

charCount.textContent=
studyText.value.length;

studyText.addEventListener("input",function(){

charCount.textContent=

this.value.length;

});

}

/* ==========================================
   Contact Character Counter
========================================== */

const messageBox =
document.querySelector("textarea[name='message']");

if(messageBox){

const counter =
document.createElement("small");

counter.id="charCounter";

counter.style.display="block";

counter.style.marginTop="8px";

counter.style.color="#666";

messageBox.parentNode.insertBefore(

counter,

messageBox.nextSibling

);

function updateCounter(){

counter.innerHTML=

messageBox.value.length+

" / 1000 characters";

}

updateCounter();

messageBox.addEventListener(

"input",

updateCounter

);

}

/* ==========================================
   Auto Resize Textarea
========================================== */

if(messageBox){

messageBox.addEventListener("input",function(){

this.style.height="auto";

this.style.height=

this.scrollHeight+"px";

});

}

/* ==========================================
   Auto Hide Alerts
========================================== */

document.querySelectorAll(".success,.error")

.forEach(function(alert){

setTimeout(function(){

alert.style.transition=".5s";

alert.style.opacity="0";

setTimeout(function(){

alert.remove();

},500);

},4000);

});

/* ==========================================
   Page Fade In
========================================== */

window.addEventListener("load",function(){

document.body.style.opacity="1";

});

/* ==========================================
   LOGIN / REGISTER
========================================== */

function showLogin(){

document.getElementById("loginForm").style.display="block";

document.getElementById("registerForm").style.display="none";

document.getElementById("loginBtn").classList.add("active");

document.getElementById("registerBtn").classList.remove("active");

}

function showRegister(){

document.getElementById("loginForm").style.display="none";

document.getElementById("registerForm").style.display="block";

document.getElementById("registerBtn").classList.add("active");

document.getElementById("loginBtn").classList.remove("active");

}

/* ==========================================
   SHOW PASSWORD
========================================== */

function togglePassword(id){

const input=document.getElementById(id);

const icon=event.currentTarget.querySelector("i");

if(input.type==="password"){

input.type="text";

icon.classList.remove("fa-eye");

icon.classList.add("fa-eye-slash");

}

else{

input.type="password";

icon.classList.remove("fa-eye-slash");

icon.classList.add("fa-eye");

}

}

/* ==========================================
   PASSWORD STRENGTH
========================================== */

const password=document.getElementById("registerPassword");

const bar=document.querySelector(".strength-bar");

const text=document.getElementById("strengthText");

if(password){

password.addEventListener("input",function(){

const value=this.value;

let score=0;

if(value.length>=8) score++;

if(/[A-Z]/.test(value)) score++;

if(/[0-9]/.test(value)) score++;

if(/[^A-Za-z0-9]/.test(value)) score++;

const colors=["#EF4444","#F59E0B","#FACC15","#22C55E"];

const labels=["Weak","Fair","Good","Strong"];

bar.style.width=(score*25)+"%";

bar.style.background=colors[Math.max(score-1,0)];

text.innerHTML="Password Strength : "+labels[Math.max(score-1,0)];

});

}

/* ==========================================
   PASSWORD MATCH
========================================== */

const confirmPassword=document.getElementById("confirmPassword");

const passwordMatch=document.getElementById("passwordMatch");

if(password && confirmPassword){

function checkPassword(){

if(confirmPassword.value===""){

passwordMatch.style.display="none";

return;

}

passwordMatch.style.display="block";

if(password.value===confirmPassword.value){

passwordMatch.innerHTML="✓ Passwords Match";

passwordMatch.style.color="#22C55E";

}

else{

passwordMatch.innerHTML="✗ Passwords do not match";

passwordMatch.style.color="#EF4444";

}

}

password.addEventListener("input",checkPassword);

confirmPassword.addEventListener("input",checkPassword);

}