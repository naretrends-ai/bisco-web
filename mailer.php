<?php
// 1. 편지 봉투(보안) 설정: 아무나 함부로 못 열어보게 규칙을 정합니다.
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST"); // 반드시 '보내기(POST)' 버튼을 누른 편지만 받습니다.

// 2. 우체부 업무 시작 (POST 요청이 들어왔을 때만 실행)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. 고객이 적은 내용 수거 및 해킹 방지(소독) 처리
    // strip_tags: 나쁜 해커가 이상한 컴퓨터 코드를 넣었을까 봐 글자만 쏙 빼내는 소독 작업입니다.
    $name = strip_tags(trim($_POST["name"]));
    $contact_info = strip_tags(trim($_POST["contact_info"])); // 고객 연락처/이메일
    $message = strip_tags(trim($_POST["message"]));

    // 4. 빈 봉투 검사: 장난치려고 이름이나 내용을 안 적고 보낸 경우 돌려보냅니다.
    if (empty($name) || empty($message)) {
        http_response_code(400); // 400 = "손님, 잘못 보내셨어요" 에러 코드
        echo json_encode(["status" => "error", "message" => "이름과 문의 내용을 모두 입력해주세요."]);
        exit;
    }

    // 5. ★★★ 배달지(디렉터님 이메일) 설정 ★★★
    $to = "bisco@bisco.kr"; // 메인 수신처 (공식 이메일)
    $cc = "bisco@gmail.com"; // 참조 수신처 (서브 이메일 - 여기로도 똑같이 한 통 더 갑니다)

    // 6. 편지지 꾸미기 (디렉터님이 메일을 열었을 때 보이는 내용)
    $subject = "[BISCO 홈페이지] 새로운 문의가 도착했습니다.";
    $email_content = "BISCO 홈페이지에서 새로운 문의가 접수되었습니다.\n\n";
    $email_content .= "---------------------------------------\n";
    $email_content .= "■ 이름(회사명): $name\n";
    $email_content .= "■ 회신받을 연락처: $contact_info\n";
    $email_content .= "---------------------------------------\n";
    $email_content .= "■ 문의 내용:\n$message\n";

    // 7. 우표 붙이고 보내는 사람 명시하기
    // noreply (답장 불가) 주소를 사용해서 스팸함으로 빠지는 것을 방지합니다.
    $headers = "From: noreply@bisco.kr\r\n"; 
    $headers .= "Cc: $cc\r\n"; // 서브 이메일로도 복사본 발송
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // 8. 최종 배달 출발! (mail 함수 실행)
    if (mail($to, $subject, $email_content, $headers)) {
        // 배달 성공
        http_response_code(200); // 200 = "성공!" 코드
        echo json_encode(["status" => "success", "message" => "문의가 성공적으로 전송되었습니다. 담당자가 확인 후 연락드리겠습니다."]);
    } else {
        // 배달 실패 (서버 문제 등)
        http_response_code(500); // 500 = "우리 쪽(서버) 문제예요" 에러 코드
        echo json_encode(["status" => "error", "message" => "메일 전송에 실패했습니다. 잠시 후 다시 시도하거나 대표번호(1533-1357)로 연락 부탁드립니다."]);
    }

} else {
    // 정상적인 홈페이지 버튼을 누르지 않고 이상한 방법으로 들어온 경우
    http_response_code(403); // 403 = "출입 금지" 에러 코드
    echo json_encode(["status" => "error", "message" => "잘못된 접근입니다."]);
}
?>