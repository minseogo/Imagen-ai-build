🌄 Imagen API Test (PHP)

Google Cloud Imagen API를 활용해 텍스트 프롬프트로 이미지를 생성하는 PHP 웹 애플리케이션입니다.
테스트 및 학습용으로 제작되었습니다.

## 🚀 주요 기능

- **텍스트-이미지 생성**: 자연어 프롬프트를 입력하여 고품질 이미지 생성
- **실시간 API 호출**: Google Cloud Imagen API를 통한 실시간 이미지 생성
- **웹 인터페이스**: 사용자 친화적인 웹 UI로 쉬운 테스트 가능
- **이미지 저장**: 생성된 이미지를 로컬에 자동 저장

## 📁 프로젝트 구조

imagen_sample/
├── config/              # 환경 설정
├── logs/images/         # 생성된 이미지 저장소
├── public/              # 웹 인터페이스 및 API 엔드포인트
├── src/                 # 인증 및 API 클라이언트
└── .gitignore


## 🔧 API 엔드포인트

### POST /api.php

**요청:**
```json
{
  "prompt": "A fantasy castle on a mountain"
}
```

**응답:**
```json
{
  "savedFile": "imagen_20241201_143022.png",
  "imageBase64": "..."
}
```


## 🐛 문제 해결

- **인증 오류** → Google Cloud 권한 및 API 활성화 확인
- **이미지 생성 오류** → API 할당량 및 프롬프트 확인
- **파일 저장 오류** → logs/images/ 권한 확인


## 📝 라이선스

이 프로젝트는 개인 학습 및 테스트 목적으로 제작되었습니다.


