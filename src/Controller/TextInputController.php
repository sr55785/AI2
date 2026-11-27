<?php

namespace App\Controller;

use App\Form\TextInputType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TextInputController extends AbstractController
{
    #[Route('/text/input', name: 'app_text_input')]
    public function index(Request $request): Response
    {
        $data = $request->getSession()->get('text_input_data', []);
        $form = $this->createForm(TextInputType::class, $data);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $request->getSession()->set('text_input_data', $data);
            $this->addFlash('success', 'Formularz został przetworzony.');

            return $this->redirectToRoute('app_text_input', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('text_input/index.html.twig', [
            'controller_name' => 'TextInputController',
            'data' => $data,
            'form' => $form,
            'submittedText' => $data['text'] ?? null,
        ]);
    }
    #[Route('/text/new', name: 'app_text_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $data = [];
        $form = $this->createForm(TextInputType::class, $data);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $request->getSession()->set('text_input_data', $data);
            $this->addFlash('success', 'Formularz został przetworzony.');

            return $this->redirectToRoute('app_text_input', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('text_input/index.html.twig', [
            'data' => $data,
            'form' => $form,
            'submittedText' => $data['text'] ?? null,
        ]);
    }
    #[Route('/text/edit', name: 'app_text_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request): Response
    {
        $data = $request->getSession()->get('text_input_data', []);
        $form = $this->createForm(TextInputType::class, $data);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $request->getSession()->set('text_input_data', $data);
            $this->addFlash('success', 'Dane zostały zaktualizowane.');

            return $this->redirectToRoute('app_text_input', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('text_input/index.html.twig', [
            'data' => $data,
            'form' => $form,
            'submittedText' => $data['text'] ?? null,
        ]);
    }
}
