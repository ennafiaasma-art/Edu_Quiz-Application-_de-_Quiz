<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['user']['role_name'] != 'student') {
    die("Access denied");
}

require_once '../../../config/DB.php';
require_once '../../Services/QuizService.php';
require_once '../../Services/QuestionService.php';
require_once '../../Services/AnswerService.php';

use Src\Services\QuizService;
use Src\Services\QuestionService;
use Src\Services\AnswerService;

$quizService = new QuizService();
$questionService = new QuestionService();
$answerService = new AnswerService();

$quizId = $_GET['id'] ?? $_POST['quiz_id'] ?? 0;

$quiz = $quizService->getQuizById($quizId);
$questions = $questionService->getQuestionsByQuiz($quizId);

$submitted = isset($_POST['submit_quiz']);

$score = 0;
$totalQuestions = count($questions);

if ($submitted) {

    foreach ($questions as $question) {

        $answers = $answerService->getAnswersByQuestion($question['id']);

        foreach ($answers as $answer) {

            if (
                isset($_POST['answers'][$question['id']]) &&
                $_POST['answers'][$question['id']] == $answer['id'] &&
                $answer['is_correct']
            ) {
                $score++;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Quiz</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#0F172A] text-white">

<div class="max-w-4xl mx-auto p-6">

    <div class="rounded-3xl bg-[#1E293B] p-8">

        <h1 class="text-3xl font-bold">
            <?= $quiz->title ?>
        </h1>

        <p class="mt-3 text-gray-300">
            <?= $quiz->description ?>
        </p>

    </div>

    <?php if ($submitted): ?>

        <div class="mt-6 bg-green-500/10 border border-green-500/30 rounded-2xl p-5">

            <h2 class="font-bold">
                Your Score : <?= $score ?>/<?= $totalQuestions ?>
            </h2>

        </div>

    <?php endif; ?>

    <form method="POST" class="mt-6 space-y-5">

        <input type="hidden" name="quiz_id" value="<?= $quizId ?>">

        <?php foreach ($questions as $index => $question): ?>

            <?php
            $answers = $answerService->getAnswersByQuestion($question['id']);
            ?>

            <div class="rounded-2xl bg-[#1E293B] p-6">

                <h2 class="text-xl font-bold mb-4">
                    Question <?= $index + 1 ?>
                </h2>

                <p class="mb-5">
                    <?= $question['question'] ?>
                </p>

                <div class="space-y-3">

                    <?php foreach ($answers as $answer): ?>

                        <?php

                        $checked = "";

                        if (
                            isset($_POST['answers'][$question['id']]) &&
                            $_POST['answers'][$question['id']] == $answer['id']
                        ) {
                            $checked = "checked";
                        }

                        $bg = "bg-[#0F172A] border border-gray-600";

                        if ($submitted) {

                            if ($answer['is_correct']) {
                                $bg = "bg-green-500/10 border border-green-500";
                            }

                            if (
                                isset($_POST['answers'][$question['id']]) &&
                                $_POST['answers'][$question['id']] == $answer['id'] &&
                                !$answer['is_correct']
                            ) {
                                $bg = "bg-red-500/10 border border-red-500";
                            }
                        }

                        ?>

                        <label class="flex items-center justify-between rounded-xl px-4 py-3 <?= $bg ?>">

                            <div class="flex items-center gap-3">

                                <input
                                    type="radio"
                                    name="answers[<?= $question['id'] ?>]"
                                    value="<?= $answer['id'] ?>"
                                    <?= $checked ?>
                                >

                                <span>
                                    <?= $answer['answer_text'] ?>
                                </span>

                            </div>

                            <?php if ($submitted && $answer['is_correct']): ?>

                                <span class="text-green-300 text-sm">
                                    Correct answer
                                </span>

                            <?php endif; ?>

                        </label>

                    <?php endforeach; ?>

                </div>

            </div>

        <?php endforeach; ?>

        <div class="rounded-2xl bg-[#1E293B] p-5 flex justify-between items-center">

            <p class="text-gray-300">
                Submit your answers
            </p>

            <button
                type="submit"
                name="submit_quiz"
                class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl font-bold"
            >
                Submit Quiz
            </button>

        </div>

    </form>

</div>

</body>
</html>