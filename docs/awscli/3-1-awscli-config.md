# AWS CLI 설정 및 역할 전환

> 명령어는 PowerShell에서 수행합니다.

## 1. AWS Configure

아래 명령어를 통해 region, output등 기본설정을 진행합니다.

```pwsh
aws confiugre
```

위 명령어 입력시 아래와 같은 항목 입력을 요구합니다.

- AccessKey - `AWS Console에서 발급받은 AccessKey`
- AccessSecretKey - `AWS Console에서 발급받은 AccessSecretKey`
- Region - `ap-northeast-2`
- Output - `json`

</br>

## 2. `~/.aws/config`에 프로파일 생성

아래 명령어를 통해 IAM Role을 사용하는 Profile을 생성합니다.

(`$AWS_ACCOUNT` 치환 후 **명령어 전체 복사 & 터미널에 붙여넣기**)

```pwsh
# Variables
$AWS_ACCOUNT='<AWS Console에서 확인 가능(12자리 숫자)>'
$IAM_ROLE_NAME='Developer'
$PROFILE_NAME='developer'

# AWS configuration directory
$AWSConfigDir = "$HOME\.aws"
if (-Not (Test-Path -Path $AWSConfigDir)) {
    New-Item -Path $AWSConfigDir -ItemType Directory
}

# AWS config file path
$AWSConfigFile = Join-Path $AWSConfigDir 'config'

# Content to append
$configContent = @"

[profile $PROFILE_NAME]
role_arn = arn:aws:iam::$AWS_ACCOUNT:role/$IAM_ROLE_NAME
source_profile = default
region = ap-northeast-2
output = json
"@

# Append to the config file
Add-Content -Path $AWSConfigFile -Value $configContent
```

설정한 Profile을 사용하려면 아래와 같이 `--profile` 옵션을 붙입니다.

```pwsh
aws s3 ls --profile=developer
# ...S3 버킷 목록 출력됨
```

매번 `--profile` 옵션을 입력하기 번거로우니 PowerShell Profile에 등록하여 자동으로 입력되도록 합니다.

아래의 명령어를 통해 PowerShell Profile 파일을 엽니다.

```pwsh
code $Profile.CurrentUserAllHosts
```

해당 파일 맨 아래에 아래와 같은 내용을 추가한 후 저장합니다.

```pwsh
# AWS Config
$Env:AWS_PROFILE = "developer"
```

아래와 같이 PowerShell에서 Profile을 다시 로드한 후 awscli의 동작을 확인합니다.

```pwsh
# Profile 다시 로드. 명령어 앞에 붙은 ".(점)" 까지 포함하여 입력합니다
. $Profile

# awscli가 developer profile로 동작하는지 확인
aws s3 ls oksuro-local-contents
### oksuro-local-contents 버킷 내용 출력되면 성공
```

끝
