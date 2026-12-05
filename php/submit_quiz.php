<?php

require_once "session_check.php";
require_once "config.php";

$user_id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] != "POST") {

    header("Location: ../quiz.php");
    exit();

}

if (!isset($_POST["answer"])) {

    die("No answers submitted.");

}

$userAnswers = $_POST["answer"];

$stmt = $conn->prepare("

SELECT

id,
question,
correct_answer,
explanation

FROM quiz_questions

WHERE user_id=?

ORDER BY id

");

$stmt->bind_param("i",$user_id);

$stmt->execute();

$result = $stmt->get_result();

$questions = [];

while($row = $result->fetch_assoc()){

    $questions[] = $row;

}

$stmt->close();

$totalQuestions = count($questions);

$correct = 0;

$wrong = 0;

$results = [];

foreach($questions as $question){

    $id = $question["id"];

    $correctAnswer = strtoupper($question["correct_answer"]);

    $userAnswer = strtoupper($userAnswers[$id] ?? "");

    $isCorrect = ($userAnswer == $correctAnswer);

    if($isCorrect){

        $correct++;

    }else{

        $wrong++;

    }

    $results[] = [

        "question"=>$question["question"],

        "correct"=>$correctAnswer,

        "selected"=>$userAnswer,

        "status"=>$isCorrect,

        "explanation"=>$question["explanation"]

    ];

}

$score = round(

($correct/$totalQuestions)*100

);

if($score>=90){

    $badge="Excellent";

    $color="#16a34a";

}

elseif($score>=75){

    $badge="Very Good";

    $color="#2563eb";

}

elseif($score>=60){

    $badge="Good";

    $color="#f59e0b";

}

else{

    $badge="Needs Improvement";

    $color="#dc2626";

}

$topic = $_SESSION["quiz_topic"] ?? "AI Generated Quiz";
$difficulty = $_SESSION["difficulty"] ?? "Medium";

$stmt = $conn->prepare("

INSERT INTO quiz_history
(
    user_id,
    topic,
    score,
    total_questions,
    correct_answers,
    wrong_answers,
    time_taken,
    difficulty,
    created_at
)

VALUES
(
    ?, ?, ?, ?, ?, ?, ?, ?, NOW()
)

");

$timeTaken = (int)($_POST["time_taken"] ?? 0);

$stmt->bind_param(

"isiiiiis",

$user_id,
$topic,
$score,
$totalQuestions,
$correct,
$wrong,
$timeTaken,
$difficulty

);

$stmt->execute();

$stmt->close();

session_regenerate_id(true);

$_SESSION["quiz_result"] = [

"score"=>$score,

"correct"=>$correct,

"wrong"=>$wrong,

"badge"=>$badge,

"color"=>$color,

"questions"=>$results

];

header("Location: ../result.php");

echo $timeTaken;

exit();