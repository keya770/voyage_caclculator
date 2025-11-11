@echo off
echo ========================================
echo Voyage Calculator - Java Spring Boot
echo ========================================
echo.

echo Checking Java installation...
java -version >nul 2>&1
if %errorlevel% neq 0 (
    echo.
    echo [ERROR] Java is not installed!
    echo.
    echo Please install Java 17:
    echo 1. Visit: https://adoptium.net/
    echo 2. Download Eclipse Temurin 17 (LTS) for Windows x64
    echo 3. Run installer
    echo 4. Restart Command Prompt and run this script again
    echo.
    start https://adoptium.net/temurin/releases/?version=17
    pause
    exit /b 1
)
echo [OK] Java found
java -version

echo.
echo Checking Maven installation...
mvn -version >nul 2>&1
if %errorlevel% neq 0 (
    echo.
    echo [ERROR] Maven is not installed!
    echo.
    echo Please install Maven:
    echo 1. Visit: https://maven.apache.org/download.cgi
    echo 2. Download apache-maven-3.9.x-bin.zip
    echo 3. Extract to C:\Program Files\Apache\maven
    echo 4. Add C:\Program Files\Apache\maven\bin to PATH
    echo 5. Restart Command Prompt and run this script again
    echo.
    start https://maven.apache.org/download.cgi
    pause
    exit /b 1
)
echo [OK] Maven found
mvn -version

echo.
echo ========================================
echo Building project...
echo ========================================
cd /d "C:\xampp\htdocs\voyage_caclculator"
call mvn clean install -DskipTests

if %errorlevel% neq 0 (
    echo.
    echo [ERROR] Build failed!
    pause
    exit /b 1
)

echo.
echo ========================================
echo Starting Spring Boot Application...
echo ========================================
echo.
echo Application will start on: http://localhost:8080
echo API Endpoint: http://localhost:8080/api/sea-route
echo.
echo Press Ctrl+C to stop the server
echo.

call mvn spring-boot:run

pause

