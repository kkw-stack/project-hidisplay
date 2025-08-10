# AWSCLI

> 1 ~ 3의 과정을 모두 수행합니다.

## 1. AWS 계정 설정 (AWS Console에서 작업)

아래와 같은 2가지 작업이 필요합니다.

1. [AccessKey, AccessSecretKey 생성](./1-1-create-access-key.md)
2. [Switch Role(역할 전환)](./1-2-switch-role.md)

1, 2 항목에 링크 걸린 문서들을 보고 순서대로 수행합니다.

<br />

## 2. AWS CLI 설치

개발환경에서는 아래와 같은 이유로 AWSCLI가 필요합니다.

- AWS SecretsManager를 이용한 Secret 파일(.env, etc...) 관리
- 개발용 더미 파일 및 더미 DB 관리 => AWS S3

[최신 버전의 AWS CLI설치 또는 업데이트](https://docs.aws.amazon.com/ko_kr/cli/latest/userguide/getting-started-install.html) 문서를 참고하여 설치합니다.

- 또는 [Chocolatey](https://chocolatey.org/), [Scoop](https://scoop.sh/)과 같은 Windows용 PackageManager를 이용하여 설치하면 인생이 편해집니다.

<br />

## 3. AWS CLI 설정 - 터미널에서 작업

아래의 문서에서 수행합니다.

- [aws configure](./3-1-awscli-config.md)

끝
