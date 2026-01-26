from selenium import webdriver
from webdriver_manager.chrome import ChromeDriverManager
from selenium.webdriver.common.keys import Keys

driver = webdriver.Chrome(ChromeDriverManager().install())
driver.get("http://localhost/The_Hunt/index.php")
driver.set_window_size(1920, 1080)

be_a_recruiter= driver.find_element_by_xpath('/html/body/header/nav/div/a[5]')
val1 = 10 # in seconds
driver.implicitly_wait(val1)
be_a_recruiter.send_keys(Keys.RETURN)

inputUsername= driver.find_element_by_name('Username')
inputPass= driver.find_element_by_name('password')
inputBtn= driver.find_element_by_class_name('btn')

inputUsername.send_keys('mobin')
inputPass.send_keys('123')
inputBtn.click()


recuiter_profile= driver.find_element_by_xpath('/html/body/header/div/div/nav/ul/li[2]/a')
recuiter_profile.click()


view_job= driver.find_element_by_xpath('//*[@id="customers"]/tbody/tr[2]/td[5]/a')
view_job.click()

view_applicant= driver.find_element_by_xpath('/html/body/div/div/div[1]/form[1]/input')
view_applicant.click()




while(True):
	continue
