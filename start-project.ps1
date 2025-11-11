# Auto-Install and Start Script for Java Spring Boot Project
# Run this script as Administrator for best results

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Voyage Calculator - Java Setup & Start" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Check if Java is installed
Write-Host "Checking Java installation..." -ForegroundColor Yellow
$javaInstalled = $false
try {
    $javaVersion = java -version 2>&1 | Select-Object -First 1
    if ($javaVersion -match "version") {
        Write-Host "[OK] Java found: $javaVersion" -ForegroundColor Green
        $javaInstalled = $true
    }
} catch {
    Write-Host "[NOT FOUND] Java is not installed" -ForegroundColor Red
}

# Check if Maven is installed
Write-Host "Checking Maven installation..." -ForegroundColor Yellow
$mavenInstalled = $false
try {
    $mavenVersion = mvn -version 2>&1 | Select-Object -First 1
    if ($mavenVersion -match "Apache Maven") {
        Write-Host "[OK] Maven found: $mavenVersion" -ForegroundColor Green
        $mavenInstalled = $true
    }
} catch {
    Write-Host "[NOT FOUND] Maven is not installed" -ForegroundColor Red
}

Write-Host ""

# If Java is not installed, provide installation instructions
if (-not $javaInstalled) {
    Write-Host "========================================" -ForegroundColor Red
    Write-Host "JAVA INSTALLATION REQUIRED" -ForegroundColor Red
    Write-Host "========================================" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please install Java 17:" -ForegroundColor Yellow
    Write-Host "1. Visit: https://adoptium.net/" -ForegroundColor Cyan
    Write-Host "2. Download: Eclipse Temurin 17 (LTS) for Windows x64" -ForegroundColor Cyan
    Write-Host "3. Run the installer" -ForegroundColor Cyan
    Write-Host "4. Restart PowerShell and run this script again" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Opening browser to download page..." -ForegroundColor Yellow
    Start-Process "https://adoptium.net/temurin/releases/?version=17"
    Write-Host ""
    Write-Host "Press any key to exit..."
    $null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
    exit 1
}

# If Maven is not installed, provide installation instructions
if (-not $mavenInstalled) {
    Write-Host "========================================" -ForegroundColor Red
    Write-Host "MAVEN INSTALLATION REQUIRED" -ForegroundColor Red
    Write-Host "========================================" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please install Maven:" -ForegroundColor Yellow
    Write-Host "1. Visit: https://maven.apache.org/download.cgi" -ForegroundColor Cyan
    Write-Host "2. Download: apache-maven-3.9.x-bin.zip" -ForegroundColor Cyan
    Write-Host "3. Extract to: C:\Program Files\Apache\maven" -ForegroundColor Cyan
    Write-Host "4. Add to PATH: C:\Program Files\Apache\maven\bin" -ForegroundColor Cyan
    Write-Host "5. Restart PowerShell and run this script again" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Opening browser to download page..." -ForegroundColor Yellow
    Start-Process "https://maven.apache.org/download.cgi"
    Write-Host ""
    Write-Host "Press any key to exit..."
    $null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
    exit 1
}

# Both are installed, proceed with build and start
Write-Host "========================================" -ForegroundColor Green
Write-Host "BUILDING PROJECT..." -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""

Set-Location "C:\xampp\htdocs\voyage_caclculator"

# Build the project
Write-Host "Running: mvn clean install -DskipTests" -ForegroundColor Yellow
mvn clean install -DskipTests

if ($LASTEXITCODE -ne 0) {
    Write-Host ""
    Write-Host "[ERROR] Build failed! Check errors above." -ForegroundColor Red
    Write-Host "Press any key to exit..."
    $null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
    exit 1
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Green
Write-Host "STARTING SPRING BOOT APPLICATION..." -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "Application will start on: http://localhost:8080" -ForegroundColor Cyan
Write-Host "API Endpoint: http://localhost:8080/api/sea-route" -ForegroundColor Cyan
Write-Host ""
Write-Host "Press Ctrl+C to stop the server" -ForegroundColor Yellow
Write-Host ""

# Start Spring Boot
mvn spring-boot:run

