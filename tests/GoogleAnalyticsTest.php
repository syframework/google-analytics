<?php
use PHPUnit\Framework\TestCase;
use Sy\Component\Html\Page;
use Sy\Component\Web\GoogleAnalytics;

class GoogleAnalyticsTest extends TestCase {

	public function testLoadsTheGtagLibrary() {
		$html = $this->render('G-ABC123');
		$this->assertStringContainsString('<script src="https://www.googletagmanager.com/gtag/js?id=G-ABC123" async></script>', $html);
	}

	public function testConfiguresTheMeasurementId() {
		$html = $this->render('G-ABC123');
		$this->assertStringContainsString("gtag('config', 'G-ABC123');", $html);
	}

	public function testRendersTheInlineScriptAsAModule() {
		$html = $this->render('G-ABC123');
		$this->assertMatchesRegularExpression('/<script type="module">\s*window\.dataLayer/', $html);
	}

	public function testLoadsTheLibraryInTheHeadAndTheConfigurationInTheBody() {
		$html = $this->render('G-ABC123');
		$head = substr($html, 0, strpos($html, '</head>'));
		$body = substr($html, strpos($html, '</head>'));
		$this->assertStringContainsString('gtag/js?id=G-ABC123', $head);
		$this->assertStringContainsString("gtag('config', 'G-ABC123')", $body);
	}

	public function testUsesTheSameIdInTheLibraryAndTheConfiguration() {
		$html = $this->render('G-ZZZ999');
		$this->assertSame(2, substr_count($html, 'G-ZZZ999'));
	}

	private function render($id) {
		$page = new Page();
		$page->addBody(new GoogleAnalytics($id));
		return strval($page);
	}

}
