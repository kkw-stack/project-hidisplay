# AccessKey, AccessSecretKey 생성

> StudioJT의 AWS Console 로그인 URL은 아래와 같습니다.
>
> - https://studio-jt.signin.aws.amazon.com/console
>
> AWS 계정은 `본인의 사내 메일함`을 확인한다(AWS 계정관련 메일이 오지 않았다면 인프라팀에 문의합니다.)

## 1. 지급받은 AWS IAM 계정으로 [AWS Console](https://ap-northeast-2.console.aws.amazon.com/console/home?region=ap-northeast-2#)에 로그인

- 계정 ID는 `studio-jt`라 입력합니다(12자리 숫자 입력할 필요 없음)

  ![alt text](./pics/create-access-key-1-1.png)

</br>

## 2. 오른쪽 위 메뉴의 "Security Credential(보안 자격 증명)" 선택

![alt text](./pics/create-access-key-1-2.png)

</br>

## 3. 스크롤을 아래로 조금 내리다 보면 나오는 엑세스 키 섹션의 "엑세스 키 만들기"를 선택

- Key는 최대 2개까지 만들 수 있습니다(사진에서 `Create access key`가 비활성화된 이유)

  ![alt text](./pics/create-access-key-1-3.png)

</br>

## 4. AccessKey, AccessSecretKey 생성 및 보관

- 키 만들기의 처음 화면은 아래와 같다. awscli를 사용할 것이므로 `Command Line Interface(CLI)`를 선택합니다.
  ![alt text](./pics/create-access-key-1-4.png)

- `설명 태그 설정`을 안내된것 처럼 잘 알아볼 수 있도록 작성한뒤 "엑세스 키 만들기"를 선택합니다.
  ![alt text](./pics/create-access-key-1-5.png)

- 아래와 같이 생성된 AccessKey를 잘 보관한다. 창을 닫으면 다시는 확인할 수 없으니 잃어버리지 않도록 주의합니다.
  ![alt text](./pics/create-access-key-1-6.png)

## 5. 다음 - MFA 등록

- [AWS Console에서 MFA 활성화](./enable-mfa-awsconsole.md) 문서에서 이어서 진행합니다.

끝.
