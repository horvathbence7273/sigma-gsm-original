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
        _webDriver.Url = "http://localhost:5173/";
        Thread.Sleep(300);
        IWebElement navbarshop = _webDriver.FindElement(By.XPath("//a[text()='Shop']"));
        navbarshop.Click();
        Thread.Sleep(300);
        Assert.IsTrue(_webDriver.Url == "http://localhost:5173/Shop");

    }
    
    [TestMethod]
    public void FromHomepageToShopAlternative()
    {
        _webDriver.Url = "http://localhost:5173/";
        Thread.Sleep(300);
        IWebElement navbarshop = _webDriver.FindElement(By.XPath("//button[text()='Go to the store']"));
        navbarshop.Click();
        Thread.Sleep(300);
        Assert.IsTrue(_webDriver.Url == "http://localhost:5173/Shop");

    }
    
    [TestMethod]
    public void FromHomepageToRepairTakesToLoginWhenNotLoggedIn()
    {
        _webDriver.Url = "http://localhost:5173/";
        Thread.Sleep(300);
        IWebElement navbarshop = _webDriver.FindElement(By.XPath("//a[text()='Repair']"));
        navbarshop.Click();
        Thread.Sleep(300);
        Assert.IsTrue(_webDriver.Url == "http://localhost:5173/Login");

    }
    
    [TestMethod]
    public void FromHomepageToRepairTakesToLoginWhenNotLoggedInAlternative()
    {
        _webDriver.Url = "http://localhost:5173/";
        Thread.Sleep(300);
        IWebElement navbarshop = _webDriver.FindElement(By.XPath("//button[text()='Fill out the form']"));
        navbarshop.Click();
        Thread.Sleep(300);
        Assert.IsTrue(_webDriver.Url == "http://localhost:5173/Login");

    }
    
    [TestMethod]
    public void FromHomepageToLogin()
    {
        _webDriver.Url = "http://localhost:5173/";
        Thread.Sleep(300);
        IWebElement navbarshop = _webDriver.FindElement(By.XPath("//a[text()='Login']"));
        navbarshop.Click();
        Thread.Sleep(300);
        Assert.IsTrue(_webDriver.Url == "http://localhost:5173/Login");

    }
    
    [TestMethod]
    public void FromHomepageToLoginToHomepage()
    {
        _webDriver.Url = "http://localhost:5173/";
        Thread.Sleep(300);
        IWebElement navbarshop = _webDriver.FindElement(By.XPath("//a[text()='Login']"));
        navbarshop.Click();
        Thread.Sleep(300);
        IWebElement sigmalogo = _webDriver.FindElement(By.XPath("//h1[text()='Sigma']"));
        sigmalogo.Click();
        Thread.Sleep(300);
        Console.WriteLine(_webDriver.Url);
        Assert.IsTrue(_webDriver.Url == "http://localhost:5173/");

    }
    
    //TODO: test register and login :*
}