<?php 
require '../config/database.php';
require '../layout/header.php';

$exam_id = $_GET['id'] ?? 0;
$exam = $conn->query("SELECT * FROM exams WHERE id = $exam_id")->fetch_assoc();
if (!$exam) die("Đề thi không tồn tại!");

$is_shuffle = $exam['is_shuffled'];
$order = $is_shuffle ? "ORDER BY RAND()" : "ORDER BY id ASC";
$questions = $conn->query("SELECT * FROM questions WHERE exam_id = $exam_id $order");
?>

<div class="row mt-3">
    <div class="col-md-9">
        <h3 class="fw-bold mb-4 text-primary"><?php echo htmlspecialchars($exam['title']); ?></h3>
        <form id="examForm" action="submit_exam.php" method="POST">
            <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
            <?php $i = 1; while($q = $questions->fetch_assoc()): 
                $opts = ['a'=>$q['a'], 'b'=>$q['b'], 'c'=>$q['c'], 'd'=>$q['d']];
                $keys = array_keys($opts);
                if($is_shuffle) shuffle($keys);
            ?>
            <div class="card mb-4 shadow-sm border-0" id="q_<?php echo $q['id']; ?>" data-ans="<?php echo $q['correct_answer']; ?>">
                <div class="card-body">
                    <h5><span class="badge bg-primary me-2">Câu <?php echo $i++; ?></span> <?php echo htmlspecialchars($q['question']); ?></h5>
                    <div class="ms-4 mt-3 options-list">
                        <?php foreach($keys as $k): ?>
                        <label class="d-block mb-2 pointer">
                            <input type="radio" name="ans[<?php echo $q['id']; ?>]" value="<?php echo $k; ?>" class="form-check-input me-2">
                            <b><?php echo strtoupper($k); ?>.</b> <?php echo htmlspecialchars($opts[$k]); ?>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-3 pt-2 border-top">
                        <button type="button" class="btn btn-sm btn-outline-info" onclick="checkAnswer(<?php echo $q['id']; ?>, this)">Kiểm tra</button>
                        <span class="feedback ms-3 fw-bold"></span>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <button type="submit" class="btn btn-success btn-lg w-100 mb-5 shadow">Nộp bài</button>
        </form>
    </div>
    <div class="col-md-3">
        <div class="card p-3 sticky-top text-center shadow-sm" style="top:20px; background:#f8f9fa;">
            <p class="mb-0 small fw-bold text-muted">THỜI GIAN CÒN LẠI</p>
            <h2 id="timer" class="display-6 fw-bold">--:--</h2>
        </div>
    </div>
</div>

<script>
function checkAnswer(id, btn) {
    let card = document.getElementById('q_'+id);
    let selected = card.querySelector('input:checked');
    if(!selected) return alert("Hãy chọn đáp án!");
    
    let correct = card.getAttribute('data-ans').toLowerCase();
    let isCorrect = selected.value.toLowerCase() === correct;
    
    card.querySelector('.feedback').innerHTML = isCorrect ? "<span class='text-success'>✅ Đúng</span>" : "<span class='text-danger'>❌ Sai (Đáp án: "+correct.toUpperCase()+")</span>";
    card.querySelector('.options-list').style.pointerEvents = "none";
    card.querySelector('.options-list').style.opacity = "0.6";
    btn.remove();
}

let timeLeft = <?php echo $exam['time_limit']; ?> * 60;
setInterval(() => {
    if(timeLeft <= 0) document.getElementById('examForm').submit();
    let m = Math.floor(timeLeft/60), s = timeLeft%60;
    document.getElementById('timer').innerText = m + ":" + (s<10?'0':'')+s;
    timeLeft--;
}, 1000);
</script>
<?php require '../layout/footer.php'; ?>