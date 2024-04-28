using OpenQA.Selenium;
using OpenQA.Selenium.Chrome;

namespace SigmaTest;

[TestClass]
public class SigmaWebTest
{
    private WebDriver _webDriver;

    [TestInitialize]
    public void InitializeWebDriver()
    {
        var chromeOptions = new ChromeOptions();
        _webDriver = new ChromeDriver(chromeOptions);
    }
    
    [TestCleanup]
    public void TeardownWebDriver()
    {
        _webDriver.Quit();
    }
    
    [TestMethod]
    public void FromHomepageToShop()
    {
        _webDriver.Url = "http://localhost:80/";
        Thread.Sleep(300);
        IWebElement navbarshop = _webDriver.FindElement(By.XPath("//a[text()='Shop']"));
        navbarshop.Click();
        Thread.Sleep(300);
        Assert.IsTrue(_webDriver.Url == "http://localhost/Shop");

    }
    
    [TestMethod]
    public void FromHomepageToShopAlternative()
    {
        _webDriver.Url = "http://localhost:80/";
        Thread.Sleep(300);
        IWebElement navbarshop = _webDriver.FindElement(By.XPath("//button[text()='Go to the store']"));
        navbarshop.Click();
        Thread.Sleep(300);
        Assert.IsTrue(_webDriver.Url == "http://localhost/Shop");

    }
    
    [TestMethod]
    public void FromHomepageToRepairTakesToLoginWhenNotLoggedIn()
    {
        _webDriver.Url = "http://localhost:80/";
        Thread.Sleep(300);
        IWebElement navbarshop = _webDriver.FindElement(By.XPath("//a[text()='Repair']"));
        navbarshop.Click();
        Thread.Sleep(300);
        Assert.IsTrue(_webDriver.Url == "http://localhost/Login");

    }
    
    [TestMethod]
    public void FromHomepageToRepairTakesToLoginWhenNotLoggedInAlternative()
    {
        _webDriver.Url = "http://localhost:80/";
        Thread.Sleep(300);
        IWebElement navbarshop = _webDriver.FindElement(By.XPath("//button[text()='Fill out the form']"));
        navbarshop.Click();
        Thread.Sleep(300);
        Assert.IsTrue(_webDriver.Url == "http://localhost/Login");

    }
    
    [TestMethod]
    public void FromHomepageToLogin()
    {
        _webDriver.Url = "http://localhost:80/";
        Thread.Sleep(300);
        IWebElement navbarshop = _webDriver.FindElement(By.XPath("//a[text()='Login']"));
        navbarshop.Click();
        Thread.Sleep(300);
        Assert.IsTrue(_webDriver.Url == "http://localhost/Login");

    }
    
    [TestMethod]
    public void FromHomepageToLoginToHomepage()
    {
        _webDriver.Url = "http://localhost:80/";
        Thread.Sleep(300);
        IWebElement navbarshop = _webDriver.FindElement(By.XPath("//a[text()='Login']"));
        navbarshop.Click();
        Thread.Sleep(300);
        IWebElement sigmalogo = _webDriver.FindElement(By.XPath("//h1[text()='Sigma']"));
        sigmalogo.Click();
        Thread.Sleep(300);
        Console.WriteLine(_webDriver.Url);
        Assert.IsTrue(_webDriver.Url == "http://localhost/");

    }
    
    //TODO: register and login tests :*
    [TestMethod]
    public void FromHomepageToLoginToRegisterThenRegister()
    {
        _webDriver.Url = "http://localhost:80/";
        Thread.Sleep(300);
        IWebElement navbarshop = _webDriver.FindElement(By.XPath("//a[text()='Login']"));
        navbarshop.Click();
        Thread.Sleep(300);
        IWebElement registerlink = _webDriver.FindElement(By.XPath("//a[text()='Register']"));
        registerlink.Click();
        Thread.Sleep(300);

        IWebElement fullnametextbox = _webDriver.FindElement(By.XPath("//input[@name='name']"));
        fullnametextbox.SendKeys("MyFullName");
        IWebElement emailtextbox = _webDriver.FindElement(By.XPath("//input[@name='email']"));
        emailtextbox.SendKeys("my.name@provider.com");
        IWebElement passwordtextbox = _webDriver.FindElement(By.XPath("//input[@name='password']"));
        passwordtextbox.SendKeys("averysecurepassword123");
        IWebElement passwordconfirmtextbox = _webDriver.FindElement(By.XPath("//input[@name='password_confirmation']"));
        passwordconfirmtextbox.SendKeys("averysecurepassword123");

        IWebElement submitbutton = _webDriver.FindElement(By.XPath("//button[text()=' Register ']"));
        submitbutton.Click();
        
        Thread.Sleep(500);
        Assert.IsTrue(_webDriver.Url == "http://localhost/Login");

    }
    
    [TestMethod]
    public void FromHomepageToLoginToRegisterThenRegisterThenLogin()
    {
        _webDriver.Url = "http://localhost:80/";
        Thread.Sleep(300);
        IWebElement navbarshop = _webDriver.FindElement(By.XPath("//a[text()='Login']"));
        navbarshop.Click();
        Thread.Sleep(300);
        IWebElement registerlink = _webDriver.FindElement(By.XPath("//a[text()='Register']"));
        registerlink.Click();
        Thread.Sleep(300);

        IWebElement registerfullnametextbox = _webDriver.FindElement(By.XPath("//input[@name='name']"));
        registerfullnametextbox.SendKeys("MyFullName");
        IWebElement registeremailtextbox = _webDriver.FindElement(By.XPath("//input[@name='email']"));
        registeremailtextbox.SendKeys("my.name@provider.com");
        IWebElement registerpasswordtextbox = _webDriver.FindElement(By.XPath("//input[@name='password']"));
        registerpasswordtextbox.SendKeys("averysecurepassword123");
        IWebElement registerpasswordconfirmtextbox = _webDriver.FindElement(By.XPath("//input[@name='password_confirmation']"));
        registerpasswordconfirmtextbox.SendKeys("averysecurepassword123");
        IWebElement registerbutton = _webDriver.FindElement(By.ClassName("login-btn-black"));
        registerbutton.Click();
        IWebElement loginlink = _webDriver.FindElement(By.XPath("//a[text()='Login']"));
        loginlink.Click();
        
        IWebElement loginemailtextbox = _webDriver.FindElement(By.XPath("//input[@name='email']"));
        loginemailtextbox.SendKeys("my.name@provider.com");
        IWebElement loginpasswordtextbox = _webDriver.FindElement(By.XPath("//input[@name='password']"));
        loginpasswordtextbox.SendKeys("averysecurepassword123");
        IWebElement loginbutton = _webDriver.FindElement(By.ClassName("login-btn-white"));
        loginbutton.Click();
        Thread.Sleep(300);
        Assert.IsTrue(_webDriver.Url == "http://localhost/");
    }
}