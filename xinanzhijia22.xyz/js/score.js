function semesterQuery() {
    // 向后端发送请求
    fetch('../find_score.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ action: 'semester' })
    })
    .then(response => response.json())
    .then(data => updateUI(data))
    .catch(error => console.error('Error:', error));
}

function yearQuery() {
    // 向后端发送请求
    fetch('../find_score.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ action: 'year' })
    })
    .then(response => response.json())
    .then(data => updateUI(data))
    .catch(error => console.error('Error:', error));
}

function updateUI(data) {
    // 更新前端UI，假设有两个<span>元素用于显示学科和成绩
    document.getElementById('Label5').innerText = '学科：' + data.subject;
    document.getElementById('Label4').innerText = '成绩：' + data.score;
}
