<?php
/* ============================================================
   파일명 : index.php
   목적   : XAMPP 환경에서 제품 컨셉 이미지를 3D 카드처럼 움직이게 테스트
   작성환경 : Windows10 + XAMPP + Apache + PHP
   설명   :
   - 업로드한 제품 이미지를 웹에 표시
   - 마우스 움직임에 따라 3D 회전 효과 적용
   - 반짝이는 glare 효과 추가
   - XAMPP localhost에서 바로 테스트 가능
============================================================ */
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Holographic Cube Concept - XAMPP Test</title>

    <style>
        /* ============================================================
           1. 기본 초기화
        ============================================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            font-family: "Malgun Gothic", "맑은 고딕", Arial, sans-serif;
            background:
                radial-gradient(circle at top, #2a3140 0%, #161b24 45%, #0b0e14 100%);
            overflow: hidden;
            color: #ffffff;
        }

        /* ============================================================
           2. 전체 레이아웃
           - 가운데 배치
           - 원근감(perspective) 적용
        ============================================================ */
        .page-wrap {
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            perspective: 1400px;
            position: relative;
        }

        /* ============================================================
           3. 제품 카드 전체 영역
        ============================================================ */
        .product-scene {
            width: min(92vw, 980px);
            aspect-ratio: 16 / 9;
            position: relative;
            transform-style: preserve-3d;
        }

        /* ============================================================
           4. 실제 회전이 적용되는 카드
        ============================================================ */
        .product-card {
            width: 100%;
            height: 100%;
            position: relative;
            border-radius: 28px;
            overflow: hidden;
            transform-style: preserve-3d;
            transition: transform 0.12s ease-out, box-shadow 0.12s ease-out;
            box-shadow:
                0 32px 70px rgba(0, 0, 0, 0.45),
                0 12px 28px rgba(0, 0, 0, 0.25);
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(6px);
        }

        /* ============================================================
           5. 제품 이미지
           - 살짝 앞으로 튀어나온 느낌을 위해 translateZ 적용
        ============================================================ */
        .product-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: translateZ(40px) scale(1.03);
            pointer-events: none;
            user-select: none;
            -webkit-user-drag: none;
        }

        /* ============================================================
           6. 빛 반사 효과 레이어
        ============================================================ */
        .glare-layer {
            position: absolute;
            inset: 0;
            border-radius: 28px;
            pointer-events: none;
            mix-blend-mode: screen;
            opacity: 0.85;
            transform: translateZ(80px);
            background:
                radial-gradient(
                    circle at 50% 50%,
                    rgba(255, 255, 255, 0.30) 0%,
                    rgba(255, 255, 255, 0.12) 14%,
                    rgba(255, 255, 255, 0.03) 28%,
                    rgba(255, 255, 255, 0) 50%
                );
        }

        /* ============================================================
           7. 카드 외곽 프레임 장식
        ============================================================ */
        .frame-layer {
            position: absolute;
            inset: 0;
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.08),
                inset 0 -1px 0 rgba(255, 255, 255, 0.03);
            pointer-events: none;
            transform: translateZ(90px);
        }

        /* ============================================================
           8. 설명 박스
        ============================================================ */
        .info-box {
			display: none;
            position: absolute;
            left: 24px;
            bottom: 24px;
            z-index: 10;
            transform: translateZ(110px);
            background: rgba(0, 0, 0, 0.40);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.10);
            border-radius: 16px;
            padding: 18px 20px;
            max-width: 520px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.25);
        }

        .info-box h1 {
            font-size: clamp(22px, 2vw, 30px);
            margin-bottom: 8px;
            font-weight: 700;
            line-height: 1.25;
        }

        .info-box p {
            font-size: clamp(13px, 1.1vw, 15px);
            line-height: 1.7;
            color: rgba(255,255,255,0.85);
        }

        /* ============================================================
           9. 상단 상태 뱃지
        ============================================================ */
        .badge {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 10;
            transform: translateZ(110px);
            background: rgba(14, 19, 27, 0.75);
            border: 1px solid rgba(120, 180, 255, 0.30);
            color: #beddff;
            padding: 10px 14px;
            border-radius: 999px;
            font-size: 13px;
            letter-spacing: 0.03em;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        }

        /* ============================================================
           10. 하단 안내 문구
        ============================================================ */
        .hint-text {
            position: fixed;
            left: 50%;
            bottom: 20px;
            transform: translateX(-50%);
            font-size: 14px;
            color: rgba(255,255,255,0.72);
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(0,0,0,0.25);
            backdrop-filter: blur(6px);
        }

        /* ============================================================
           11. 모바일 대응
        ============================================================ */
        @media (max-width: 768px) {
            .page-wrap {
                padding: 16px;
            }

            .product-scene {
                width: 96vw;
            }

            .info-box {
                left: 14px;
                right: 14px;
                bottom: 14px;
                max-width: none;
                padding: 14px 16px;
            }

            .badge {
                top: 12px;
                left: 12px;
                font-size: 12px;
                padding: 8px 12px;
            }

            .hint-text {
                font-size: 12px;
                bottom: 12px;
            }
        }
    </style>
</head>
<body>

<div class="page-wrap">
    <div class="product-scene" id="productScene">
        <div class="product-card" id="productCard">

            <!-- 상태 표시 -->
            <div class="badge">XAMPP Local Test / 3D Concept Viewer</div>

            <!-- 제품 이미지 -->
            <img
                src="assets/images/product.png"
                alt="홀로그램 큐브 제품 컨셉 이미지"
                class="product-image"
                id="productImage"
                draggable="false"
            >

            <!-- 빛 반사 효과 -->
            <div class="glare-layer" id="glareLayer"></div>

            <!-- 외곽 프레임 -->
            <div class="frame-layer"></div>

            <!-- 설명 텍스트 -->
            <div class="info-box">
                <h1>Holographic Cube Product Concept</h1>
                <p>
                    이 페이지는 XAMPP 환경에서 제품 컨셉 이미지를 3D 카드처럼 보이게 테스트하는 예제입니다.
                    마우스를 움직이면 이미지가 기울어지고, 빛 반사 효과가 따라 움직이도록 구성했습니다.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="hint-text">마우스를 이미지 위에서 움직여 보세요.</div>

<script>
/* ============================================================
   12. 3D 인터랙션 스크립트
   - 마우스 위치에 따라 카드 회전
   - glare(빛 반사) 위치 이동
   - 그림자 방향도 변경
============================================================ */

const productScene = document.getElementById('productScene');
const productCard = document.getElementById('productCard');
const glareLayer = document.getElementById('glareLayer');

/* ------------------------------------------------------------
   최대 회전 각도
   값이 너무 크면 과장되어 어색하고,
   너무 작으면 반응이 약해 보입니다.
------------------------------------------------------------ */
const MAX_ROTATE = 14;

/* ------------------------------------------------------------
   확대 배율
   마우스 올렸을 때 살짝 커지게 해서 고급스러운 느낌 추가
------------------------------------------------------------ */
const SCALE = 1.03;

/* ------------------------------------------------------------
   마우스 이동 이벤트
------------------------------------------------------------ */
productScene.addEventListener('mousemove', function(e) {
    const rect = productScene.getBoundingClientRect();

    // 현재 마우스 위치를 카드 내부 좌표로 계산
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;

    // 0 ~ 1 비율 좌표
    const px = x / rect.width;
    const py = y / rect.height;

    // 중심 기준 -0.5 ~ 0.5 좌표
    const cx = px - 0.5;
    const cy = py - 0.5;

    // 회전값 계산
    const rotateY = cx * MAX_ROTATE * 2;
    const rotateX = -cy * MAX_ROTATE * 2;

    // 실제 카드 회전 적용
    productCard.style.transform =
        'rotateX(' + rotateX + 'deg) ' +
        'rotateY(' + rotateY + 'deg) ' +
        'scale(' + SCALE + ')';

    // glare 위치 이동
    const glareX = px * 100;
    const glareY = py * 100;

    glareLayer.style.background =
        'radial-gradient(' +
            'circle at ' + glareX + '% ' + glareY + '%,' +
            'rgba(255,255,255,0.34) 0%,' +
            'rgba(255,255,255,0.16) 12%,' +
            'rgba(255,255,255,0.05) 26%,' +
            'rgba(255,255,255,0) 50%' +
        ')';

    // 그림자 방향도 약간 바꿔서 입체감 강화
    const shadowX = cx * 34;
    const shadowY = cy * 24;

    productCard.style.boxShadow =
        (-shadowX) + 'px ' + (26 + shadowY) + 'px 70px rgba(0,0,0,0.45), ' +
        ((-shadowX) / 2) + 'px ' + (12 + shadowY / 2) + 'px 28px rgba(0,0,0,0.25)';
});

/* ------------------------------------------------------------
   마우스가 카드 영역에서 벗어났을 때 원상복귀
------------------------------------------------------------ */
productScene.addEventListener('mouseleave', function() {
    productCard.style.transform = 'rotateX(0deg) rotateY(0deg) scale(1)';
    productCard.style.boxShadow =
        '0 32px 70px rgba(0, 0, 0, 0.45), 0 12px 28px rgba(0, 0, 0, 0.25)';

    glareLayer.style.background =
        'radial-gradient(' +
            'circle at 50% 50%,' +
            'rgba(255,255,255,0.30) 0%,' +
            'rgba(255,255,255,0.12) 14%,' +
            'rgba(255,255,255,0.03) 28%,' +
            'rgba(255,255,255,0) 50%' +
        ')';
});

/* ------------------------------------------------------------
   모바일 터치 대응
   - 터치에서도 비슷한 회전 효과
------------------------------------------------------------ */
productScene.addEventListener('touchmove', function(e) {
    const touch = e.touches[0];
    const rect = productScene.getBoundingClientRect();

    const x = touch.clientX - rect.left;
    const y = touch.clientY - rect.top;

    const px = x / rect.width;
    const py = y / rect.height;

    const cx = px - 0.5;
    const cy = py - 0.5;

    const rotateY = cx * MAX_ROTATE * 2;
    const rotateX = -cy * MAX_ROTATE * 2;

    productCard.style.transform =
        'rotateX(' + rotateX + 'deg) ' +
        'rotateY(' + rotateY + 'deg) ' +
        'scale(' + SCALE + ')';
}, { passive: true });

productScene.addEventListener('touchend', function() {
    productCard.style.transform = 'rotateX(0deg) rotateY(0deg) scale(1)';
});
</script>

</body>
</html>