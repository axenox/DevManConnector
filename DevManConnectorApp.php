<?php
namespace axenox\DevManConnector;

use exface\Core\Interfaces\InstallerInterface;
use exface\Core\CommonLogic\Model\App;

class DevManConnectorApp extends App
{
    /**
     * 
     * {@inheritDoc}
     * @see \exface\Core\CommonLogic\Model\App::getInstaller()
     */
    public function getInstaller(InstallerInterface $injected_installer = null)
    {
        $installer = parent::getInstaller($injected_installer);

        // Built-in AI agents and skills
        if (class_exists('\\axenox\\GenAI\\Common\\AiAgentInstaller')) {
            $aiInstaller = new \axenox\GenAI\Common\AiAgentInstaller($this->getSelector());
            $installer->addInstaller($aiInstaller);
        }
        
        return $installer;
    }
}	