// フォーム要素を取得　（HTML側のformにid="contactForm"を付与しておいてください）
const form = document.querySelector('form');

if (form) {
    form.addEventListener('submit', function(event) {
        // 各入力項目の値を取得
        const name = document.getElementById('name').value;
        const companyName =document.getElementById('companyName').value;
        const email =document.getElementById('email').value;
        const age =document.getElementById('age').value;
        const message =document.getElementById('message').value;

        // 未入力チェック（どれか一つでも空欄の場合）
        if (name === '' || companyName === '' || email === '' || age === '' || message === '') {
            // 送信キャンセルする
            event.preventDefault();
            // エラーメッセージを表示する
            alert('必須項目が未入力です入力内容をご確認ください。 ');
            return; // ここで処理を終了する
        }

        // すべて入力されている場合：確認ダイアログ（confirm）を表示する
        const confirmMessage =
        "下記の内容を本当に送信しますか？\n\n" +
        "お名前:" + name + "\n" +
        "会社名:" + companyName + "\n" +
        "メールアドレス:" + email + "\n" +
        "年齢:" + age + "\n" +
        "お問い合わせ内用:" + message;

        // window.confirmを使ってダイアログを表示
        const isOk = window.confirm(confirmMessage);

        // キャンセルが押された場合
        if (!isOk) {
            // 送信を中止する
            event.preventDefault();
        }
        // OKが押された場合は何もしない
    });
}

        // 背景色を順番に変更する機能
        // 押してみてね　ボタンを取得する
        const btn = document.querySelector('.submit-btn button') || document.querySelector('button');
        // 背景色を変更する要素footerを取得する
        const footer = document.querySelector('footer');
        // 4つの色を配列に保存する
        const colors = ['blue', 'red', 'yellow', 'gray'];
        // 現在の色の位置
        let currentIndex = 0;
        //ボタンが存在する場合のみ、クリックイベントを設定する
        if (btn && footer) {
            btn.addEventListener('click', function() {
                // 現在のインデックスに対応する色をfooterの背景色に設定する
                footer.style.backgroundColor = colors[currentIndex];
                // 次に色に進める
                currentIndex = (currentIndex + 1) % colors.length;
            
            });
}