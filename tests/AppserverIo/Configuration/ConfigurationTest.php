<?php

/**
 * AppserverIo\Configuration\ConfigurationTest
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 * PHP version 5
 *
 * @author    Tim Wagner <tw@techdivision.com>
 * @copyright 2015 TechDivision GmbH <info@techdivision.com>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      http://github.com/appserver-io/configuration
 * @link      http://www.appserver.io
 */

namespace AppserverIo\Configuration;

/**
 * Test implementation for the XML based configuration implementation.
 *
 * @author    Tim Wagner <tw@techdivision.com>
 * @copyright 2015 TechDivision GmbH <info@techdivision.com>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      http://github.com/appserver-io/configuration
 * @link      http://www.appserver.io
 */
class ConfigurationTest extends \PHPUnit\Framework\TestCase
{

    /**
     * The configuration instance to test.
     *
     * @var \AppserverIo\Configuration\Interfaces\ConfigurationInterface
     */
    protected $configuration;

    /**
     * Initializes the configuration instance to test.
     *
     * @return void
     */
    public function setUp(): void
    {
        $this->configuration = new Configuration();
    }

    /**
     * Test if a manually added configuration instance
     * will has been added correctly.
     *
     * @return void
     */
    public function testHasChildrenByAddingOneManually()
    {
        $child = new Configuration('foo');
        $this->configuration->addChild($child);
        $this->assertTrue($this->configuration->hasChildren());
    }

    /**
     * Test if a manually added configuration instance
     * will has been added correctly.
     *
     * @return void
     */
    public function testGetChildrenByAddingOneManually()
    {
        $child = new Configuration('foo');
        $this->configuration->addChild($child);
        $this->assertSame(
            array(
                $child
            ),
            $this->configuration->getChildren()
        );
    }

    /**
     * Test if a configuration init with a SimpleXMLElement
     * has been added correctly.
     *
     * @return void
     */
    public function testHasChildrenByInitWithSimpleXmlElement()
    {
        $this->configuration->init($this->getTestNode());
        $this->assertTrue($this->configuration->hasChildren());
    }

    /**
     * Tests the remove children method when removing one child.
     *
     * @return void
     */
    public function testRemoveChildsWithOneChild()
    {
        $this->configuration->init($this->getTestNode('test', 'testValue'));
        $this->assertTrue($this->configuration->hasChildren());
        $this->configuration->removeChilds('/test/testNode');
        $this->assertFalse($this->configuration->hasChildren());
    }

    /**
     * Test's the remove children method with an invalid path.
     *
     * @return void
     */
    public function testRemoveChildsWithInvalidPath()
    {
        $this->configuration->init($this->getTestNode('test', 'testValue'));
        $this->assertTrue($this->configuration->hasChildren());
        $this->configuration->removeChilds('/invalid/path');
        $this->assertTrue($this->configuration->hasChildren());
    }

    /**
     * Test's the remove children method with an invalid path.
     *
     * @return void
     */
    public function testRemoveChildsOnLastChild()
    {
        $this->configuration->init($this->getTestNode('test', 'testValue'));
        $this->assertTrue($this->configuration->hasChildren());
        $this->configuration->removeChilds('/test/testNode/testValue');
        $this->assertFalse($this->configuration->hasChildren());
    }

    /**
     * Test if a configuration init with a SimpleXMLElement
     * has been added correctly.
     *
     * @return void
     */
    public function testGetChildrenByInitWithSimpleXmlElement()
    {
        $this->configuration->init($this->getTestNode('test', 'testValue'));
        $toBeTested = new Configuration('testNode');
        $toBeTested->setAttr('test');
        $toBeTested->setValue('testValue');
        $this->assertEquals(
            array(
                $toBeTested
            ),
            $this->configuration->getChildren()
        );
    }

    /**
     * Test to initialize the configuration from a simple XML file.
     *
     * @return void
     */
    public function testInitFromFile()
    {
        $this->configuration->initFromFile(__DIR__ . '/_files/META-INF/appserver-ds.xml');

        $driver = $this->configuration->getChild('/datasources/datasource/database/driver');
        $user = $this->configuration->getChild('/datasources/datasource/database/user');
        $password = $this->configuration->getChild('/datasources/datasource/database/password');
        $databaseName = $this->configuration->getChild('/datasources/datasource/database/databaseName');

        $this->assertEquals('pdo_mysql', $driver);
        $this->assertEquals('appserver', $user);
        $this->assertEquals('appserver', $password);
        $this->assertEquals('appserver_ApplicationServer', $databaseName);
    }

    /**
     * Test to initialize the configuration from a DOM document.
     *
     * @return void
     */
    public function testInitFromDomDocument()
    {
        $domDocument = new \DOMDocument();
        $domDocument->load(__DIR__ . '/_files/META-INF/appserver-ds.xml');

        $this->configuration->initFromDomDocument($domDocument);

        $driver = $this->configuration->getChild('/datasources/datasource/database/driver');
        $user = $this->configuration->getChild('/datasources/datasource/database/user');
        $password = $this->configuration->getChild('/datasources/datasource/database/password');
        $databaseName = $this->configuration->getChild('/datasources/datasource/database/databaseName');

        $this->assertEquals('pdo_mysql', $driver);
        $this->assertEquals('appserver', $user);
        $this->assertEquals('appserver', $password);
        $this->assertEquals('appserver_ApplicationServer', $databaseName);
    }

    /**
     * Creates a SimpleXMLElement representing a test
     * configuration element.
     *
     * @return \SimpleXMLElement The test configuration element
     */
    protected function getTestNode($attr = null, $value = null)
    {
        return new \SimpleXMLElement(
            '<?xml version="1.0" encoding="UTF-8"?>
            <test>
            <testNode attr="' . $attr . '">' . $value . '</testNode>
            </test>'
        );
    }

    /**
     * Tests the getData() method with an existing key.
     *
     * @return void
     */
    public function testGetDataAvailable()
    {
        $this->configuration->setData('foo', 'bar');
        $this->assertEquals('bar', $this->configuration->getData('foo'));
    }

    /**
     * Tests the getData() method with a not existing key.
     *
     * @return void
     */
    public function testGetDataNotAvailable()
    {
        $this->assertNull($this->configuration->getData('foo'));
    }

    /**
     * Tests the configuration's equals method be return FALSE if
     * not a reference has been passed.
     *
     * @return void
     */
    public function testEqualsAndExpectFalse()
    {
        $this->configuration->init($this->getTestNode('test', 'testValue'));
        $configuration = new Configuration();
        $configuration->init($this->getTestNode('test', 'testValue'));
        $this->assertFalse($this->configuration->equals($configuration));
    }

    /**
     * Tests the configuration's equals method be return TRUE if
     * a reference has been passed.
     *
     * @return void
     */
    public function testEqualsAndExpectTrue()
    {
        $this->configuration->init($this->getTestNode('test', 'testValue'));
        $this->assertTrue($this->configuration->equals($this->configuration));
    }

    /**
     * Tests if NULL will be returned if an invalid configuration
     * path has been requested.
     *
     * @return void
     */
    public function testGetChildWithInvalidPath()
    {
        $this->assertNull($this->configuration->getChild('/invalid/path'));
    }

    /**
     * Tests if the method returns FALSE if the configuration
     * has NO children.
     *
     * @return void
     */
    public function testHasChildrenWithEmptyConfiguration()
    {
        $this->assertFalse($this->configuration->hasChildren());
    }

    /**
     * Tests if the method returns TRUE if the configuration
     * HAS children.
     *
     * @return void
     */
    public function testHasChildrenWithConfiguration()
    {
        $this->configuration->init($this->getTestNode('test', 'testValue'));
        $this->assertTrue($this->configuration->hasChildren());
    }

    /**
     * Tests if the magic function __call throws an exception if invoked
     * nor with a getter or setter.
     *
     * @return void
     *
     */
    public function testCallMagicFunctionNoGetterOrSetter()
    {
        $this->expectException(\Exception::class);
        $this->configuration->someUnknownPath();
    }

    /**
     * Tests if the magic function __call returns NULL if invoked
     * with a non existing child or attribute name.
     *
     * @return void
     */
    public function testCallMagicFunctionWithInvalidPath()
    {
        $this->assertNull($this->configuration->getSomeUnknownPath());
    }

    /**
     * Tests if the magic function __call returns the configuration value
     * if invoked with a existing child name.
     *
     * @return void
     */
    public function testCallMagicFunctionWithValidChildName()
    {
        $this->configuration->init($this->getTestNode('test', 'testValue'));
        $this->assertInstanceOf('AppserverIo\Configuration\Configuration', $this->configuration->getTestNode());
    }

    /**
     * Tests if the magic function __call returns the configuration value
     * if invoked with a existing child name.
     *
     * @return void
     */
    public function testCallMagicFunctionWithValidAttributeName()
    {
        $this->configuration->init($this->getTestNode($testAttrValue = 'test', 'testValue'));
        $this->assertEquals(
            $testAttrValue,
            $this->configuration->getTestNode()
                ->getAttr()
        );
    }

    /**
     * Tests if the merge of two datasources into the application server
     * configuration returns the expected configuration node structure.
     *
     * @return void
     */
    public function testMergeDatasourcesIntoAppserver()
    {
        $configurationOne = new Configuration();
        $configurationOne->initFromFile(__DIR__ . '/_files/META-INF/appserver-ds.xml');
        $configurationTwo = new Configuration();
        $configurationTwo->initFromFile(__DIR__ . '/_files/META-INF/appserver-01-ds.xml');
        $configurationOne->merge($configurationTwo);
        $this->configuration->initFromFile(__DIR__ . '/../../_files/appserver.xml');
        $this->configuration->addChild($configurationOne);
        $this->assertCount(2, $this->configuration->getChilds('/appserver/datasources/datasource'));
    }

    /**
     * Tests if the merge of two datasources returns the expected
     * configuration node structure.
     *
     * @return void
     */
    public function testMergeDatasources()
    {
        $configuration = new Configuration();
        $configuration->initFromFile(__DIR__ . '/_files/META-INF/appserver-01-ds.xml');
        $this->configuration->initFromFile(__DIR__ . '/_files/META-INF/appserver-ds.xml');
        $this->configuration->merge($configuration);
        $this->assertCount(2, $this->configuration->getChilds('/datasources/datasource'));
    }

    public function testGetPosition()
    {

        $configuration = new Configuration();
        $configuration->initFromFile(__DIR__ . '/_files/META-INF/di.xml');

        $bean = $configuration->getChild('/di/beans/bean');

        $beanRef = $bean->getChild('/bean/bean-ref');
        $this->assertSame(3, $beanRef->getPosition());
        $persistenceUnitRef = $bean->getChild('/bean/persistence-unit-ref');
        $this->assertSame(4, $persistenceUnitRef->getPosition());
    }
}
