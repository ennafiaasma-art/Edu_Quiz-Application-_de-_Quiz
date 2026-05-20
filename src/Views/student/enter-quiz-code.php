<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: ../auth/login.php');
    exit;
}

if (($_SESSION['user']['role_name'] ?? '') !== 'student') {
    die('Access denied');
}

require_once __DIR__ . '/../../../config/DB.php';
require_once __DIR__ . '/../../Services/QuizService.php';

use Src\Services\QuizService;

$quizService = new QuizService();
$error = '';
$accessCode = '';

if (isset($_SESSION['user']['role_name'])) {
   return $_SESSION['user']['role_name'];
} else {
   return '';
}
    if ($accessCode === '') {
        $error = 'Please enter a quiz access code.';
    } else {
        $quiz = $quizService->findByAccessCode($accessCode);

        if ($quiz && !empty($quiz['id'])) {
            header('Location: take-quiz.php?id=' . (int)$quiz['id']);
            exit;
        }

        $error = 'Invalid quiz code. Please try again.';
    }

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Enter Quiz Code</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#0F172A] text-[#F8FAFC] font-sans">

<div class="min-h-screen flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-xl">
        <div class="rounded-3xl border border-[#475569]/30 bg-[#1E293B] p-8 shadow-2xl shadow-slate-950/40">
            <div class="mb-8">
                <span class="inline-flex items-center rounded-full border border-[#2563EB]/30 bg-[#2563EB]/10 px-4 py-1.5 text-sm font-semibold text-[#60A5FA]">
                    Quiz Access
                </span>
                <h1 class="mt-5 text-3xl font-bold tracking-tight text-white">
                    Enter your quiz code
                </h1>
                <p class="mt-3 text-sm leading-6 text-[#CBD5E1]">
                    Ask your teacher for the access code, then paste it here to start the quiz.
                </p>
            </div>

            <?php if ($error): ?>
                <div class="mb-5 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-200">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">
                <div>
                    <label for="access_code" class="mb-2 block text-sm font-semibold text-[#F8FAFC]">Quiz Access Code</label>
                    <input
                        type="text"
                        id="access_code"
                        name="access_code"
                        value="<?= htmlspecialchars($accessCode); ?>"
                        placeholder="Enter code like ABC123"
                        class="w-full rounded-xl border border-[#475569]/50 bg-[#0F172A] px-4 py-3 text-white placeholder:text-[#94A3B8] outline-none transition-all duration-300 focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/40"
                        required
                    >
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-[#2563EB] to-[#1D4ED8] px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/20 transition-all duration-300 hover:from-[#1D4ED8] hover:to-[#1E40AF] hover:scale-[1.01]">
                        Start Quiz
                    </button>
                    <a href="dashboard.php" class="inline-flex items-center justify-center rounded-xl border border-[#475569]/50 bg-[#0F172A]/60 px-6 py-3.5 text-sm font-semibold text-[#CBD5E1] transition-all duration-300 hover:border-[#64748B] hover:bg-[#111827]">
                        Back to dashboard
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>