<?php

namespace App\Command;

use App\Entity\Post;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:create-post',
    description: 'Додає новий пост'
)]
class CreatePostCommand extends Command
{
    public function __construct(private EntityManagerInterface $em)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('title', InputArgument::REQUIRED, 'Заголовок')
            ->addArgument('body',  InputArgument::REQUIRED, 'Текст');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $post = new Post();
        $post->setMain($input->getArgument('title'))
            ->setBody($input->getArgument('body'));

        $this->em->persist($post);
        $this->em->flush();

        $io->success(sprintf('Пост "%s" створено!', $post->getMain()));
        return Command::SUCCESS;
    }
}