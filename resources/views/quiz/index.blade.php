<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Quiz — Мини тест</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
    :root {
      --primary: #e1306c;
      --secondary: #f77737;
      --bg: #fafafa;
      --text: #262626;
    }
    * { box-sizing: border-box; }
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
      margin: 0; background: var(--bg); color: var(--text);
      display: flex; min-height: 100vh; align-items: center; justify-content: center;
    }
    .app {
      width: 100%; max-width: 800px;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0,0,0,.1);
      padding: 20px;
    }
    header {
      margin-bottom: 20px;
    }
    .title {
      font-size: 22px;
      font-weight: 700;
      background: linear-gradient(45deg, var(--primary), var(--secondary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .status { font-size: 14px; opacity: .7; }
    .timer { font-variant-numeric: tabular-nums; font-weight: 600; }
    .bar {
      height: 8px;
      background: #eee;
      border-radius: 99px;
      overflow: hidden;
      margin-top: 8px;
    }
    .bar > div {
      height: 100%;
      width: 0;
      background: linear-gradient(90deg, var(--primary), var(--secondary));
      transition: width .2s;
    }
    .card {
      border: 1px solid #eee;
      border-radius: 12px;
      padding: 18px;
      margin: 14px 0;
      background: #fff;
    }
    .q-text { font-size: 18px; margin-bottom: 12px; font-weight: 500; }
    .options { display: grid; gap: 10px; }
    .opt {
      padding: 12px 16px;
      border: 1px solid #e5e7eb;
      border-radius: 10px;
      cursor: pointer;
      background: #fafafa;
      transition: all .2s;
    }
    .opt:hover {
      background: #fdf2f8;
      border-color: var(--primary);
    }
    .nav {
      display: flex;
      gap: 10px;
      justify-content: space-between;
      margin-top: 10px;
      flex-wrap: wrap;
    }
    .btn {
      padding: 10px 16px;
      border-radius: 10px;
      border: none;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: all .2s;
    }
    .btn.primary {
      background: linear-gradient(45deg, var(--primary), var(--secondary));
      color: #fff;
    }
    .btn.primary:hover { opacity: .9; }
    .btn[disabled] { opacity: .6; cursor: not-allowed; }
    .result { text-align: center; padding: 24px 10px; }
    .kpi {
      display: grid;
      grid-template-columns: repeat(auto-fit,minmax(120px,1fr));
      gap: 10px; margin: 16px 0;
    }
    .kpi .box {
      border: 1px solid #eee;
      border-radius: 10px;
      padding: 14px;
      background: #fafafa;
    }
    .answers { display: grid; gap: 12px; margin-top: 10px; }
    .answers .ans {
      border: 1px solid #eee;
      border-radius: 10px;
      padding: 12px;
      background: #fff;
    }
    .ans .tag { font-size: 12px; margin-left: 6px; }
    .is-correct { color: #047857; }
    .is-wrong { color: #b91c1c; }
  </style>
</head>
<body>
<main class="app">
  <header aria-live="polite">
    <div class="title" id="quizTitle">Загрузка…</div>
    <div class="status">
      <span id="progressText">Вопрос 0 из 0</span> · <span class="timer" id="timer">00:00</span>
    </div>
    <div class="bar">
      <div id="barFill" style="width:0%"></div>
    </div>
  </header>

  <section id="screenQuestion" class="card">
    <div class="q-text" id="qLabel">Вопрос…</div>
    <div id="options" class="options"></div>
    <div class="nav">
      <div><button class="btn" id="btnPrev">Назад</button></div>
      <div style="display:flex; gap:10px">
        <button class="btn" id="btnNext">Далее</button>
        <button class="btn primary" id="btnFinish">Завершить</button>
      </div>
    </div>
  </section>

  <section id="screenResult" class="card" hidden>
    <div class="result">
      <h2>Результат</h2>
      <div class="kpi">
        <div class="box"><div class="muted">Правильных</div><div id="kpiCorrect">—</div></div>
        <div class="box"><div class="muted">Всего</div><div id="kpiTotal">—</div></div>
        <div class="box"><div class="muted">Процент</div><div id="kpiPercent">—</div></div>
        <div class="box"><div class="muted">Статус</div><div id="kpiStatus">—</div></div>
      </div>
      <div>
        <button class="btn" id="btnReview">Посмотреть ответы</button>
        <button class="btn" id="btnRetry">Пройти заново</button>
      </div>
    </div>
    <div id="review" class="answers" hidden></div>
  </section>
</main>

<script>
const questions = [
  {
    text: "Что такое Laravel?",
    options: [
      { text: "Фреймворк PHP", correct: true },
      { text: "База данных", correct: false },
      { text: "Язык программирования", correct: false },
    ],
  },
  {
    text: "Что такое MySQL?",
    options: [
      { text: "Система управления базами данных", correct: true },
      { text: "Фреймворк JS", correct: false },
      { text: "Операционная система", correct: false },
    ],
  },
  {
    text: "JavaScript — это…",
    options: [
      { text: "Язык разметки", correct: false },
      { text: "Язык программирования", correct: true },
      { text: "База данных", correct: false },
    ],
  },
];

// DOM элементы
const quizTitle = document.getElementById("quizTitle");
const progressText = document.getElementById("progressText");
const timerEl = document.getElementById("timer");
const barFill = document.getElementById("barFill");

const screenQuestion = document.getElementById("screenQuestion");
const qLabel = document.getElementById("qLabel");
const optionsEl = document.getElementById("options");

const btnPrev = document.getElementById("btnPrev");
const btnNext = document.getElementById("btnNext");
const btnFinish = document.getElementById("btnFinish");

const screenResult = document.getElementById("screenResult");
const kpiCorrect = document.getElementById("kpiCorrect");
const kpiTotal = document.getElementById("kpiTotal");
const kpiPercent = document.getElementById("kpiPercent");
const kpiStatus = document.getElementById("kpiStatus");
const btnReview = document.getElementById("btnReview");
const btnRetry = document.getElementById("btnRetry");
const reviewEl = document.getElementById("review");

// Переменные состояния
let current = 0;
let answers = [];
let timer;
let secondsPassed = 0;

// Формат времени
function formatTime(sec) {
  const m = String(Math.floor(sec / 60)).padStart(2, "0");
  const s = String(sec % 60).padStart(2, "0");
  return `${m}:${s}`;
}

// Запуск таймера
function startTimer() {
  timer = setInterval(() => {
    secondsPassed++;
    timerEl.textContent = formatTime(secondsPassed);
  }, 1000);
}

// Показать вопрос
function showQuestion(index) {
  const q = questions[index];
  qLabel.textContent = q.text;

  // Счётчик
  progressText.textContent = `Вопрос ${index + 1} из ${questions.length}`;
  barFill.style.width = `${((index + 1) / questions.length) * 100}%`;

  // Ответы
  optionsEl.innerHTML = "";
  q.options.forEach((opt, i) => {
    const id = `q${index}_o${i}`;
    const wrapper = document.createElement("label");
    wrapper.className = "opt";
    wrapper.innerHTML = `
      <input type="radio" name="q${index}" id="${id}" value="${i}">
      <span>${opt.text}</span>
    `;
    optionsEl.appendChild(wrapper);
  });

  // Восстановить выбор
  if (answers[index] !== undefined) {
    const selected = optionsEl.querySelector(
      `input[value="${answers[index]}"]`
    );
    if (selected) selected.checked = true;
  }

  btnPrev.disabled = index === 0;
  btnNext.disabled = index === questions.length - 1;
}

// Сбор ответа
function saveAnswer() {
  const checked = optionsEl.querySelector("input:checked");
  if (checked) answers[current] = Number(checked.value);
}

// Показать результат
function showResult() {
  clearInterval(timer);
  screenQuestion.hidden = true;
  screenResult.hidden = false;

  const total = questions.length;
  let correct = 0;
  questions.forEach((q, i) => {
    if (answers[i] !== undefined && q.options[answers[i]].correct) {
      correct++;
    }
  });

  kpiCorrect.textContent = correct;
  kpiTotal.textContent = total;
  const percent = Math.round((correct / total) * 100);
  kpiPercent.textContent = percent + "%";
  kpiStatus.textContent = percent >= 50 ? "Сдал" : "Не сдал";
}

// Просмотр ответов
function reviewAnswers() {
  reviewEl.hidden = false;
  reviewEl.innerHTML = "";
  questions.forEach((q, i) => {
    const div = document.createElement("div");
    div.className = "ans";
    const chosen = answers[i];
    let text = `<strong>${i + 1}. ${q.text}</strong><br>`;
    q.options.forEach((opt, j) => {
      const isChosen = chosen === j;
      const correct = opt.correct;
      let cls = "";
      let tag = "";
      if (isChosen && correct) {
        cls = "is-correct";
        tag = "(ваш ответ, верно)";
      } else if (isChosen && !correct) {
        cls = "is-wrong";
        tag = "(ваш ответ, ошибка)";
      } else if (correct) {
        cls = "is-correct";
        tag = "(правильный)";
      }
      text += `<div class="${cls}">${opt.text} <span class="tag">${tag}</span></div>`;
    });
    div.innerHTML = text;
    reviewEl.appendChild(div);
  });
}

// Обработчики
btnNext.addEventListener("click", () => {
  saveAnswer();
  if (current < questions.length - 1) {
    current++;
    showQuestion(current);
  }
});

btnPrev.addEventListener("click", () => {
  saveAnswer();
  if (current > 0) {
    current--;
    showQuestion(current);
  }
});

btnFinish.addEventListener("click", () => {
  saveAnswer();
  showResult();
});

btnReview.addEventListener("click", reviewAnswers);

btnRetry.addEventListener("click", () => {
  current = 0;
  answers = [];
  secondsPassed = 0;
  timerEl.textContent = "00:00";
  screenResult.hidden = true;
  screenQuestion.hidden = false;
  showQuestion(0);
  clearInterval(timer);
  startTimer();
});

// Старт
quizTitle.textContent = "Мини-тест";
showQuestion(0);
startTimer();
</script>

</body>
</html>