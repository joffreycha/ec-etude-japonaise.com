package ec.etudejaponaise.controllers;

import javax.validation.Valid;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.data.domain.Page;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.validation.BindingResult;
import org.springframework.web.bind.annotation.CrossOrigin;
import org.springframework.web.bind.annotation.DeleteMapping;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.PutMapping;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RequestParam;

import ec.etudejaponaise.models.Publication;
import ec.etudejaponaise.services.PublicationService;

@Controller
@CrossOrigin
@RequestMapping("bibliographie")
public class PublicationController {

	@Autowired private PublicationService publicationService;
	
	@PostMapping("admin")
	public String save(Model model, @Valid Publication p, BindingResult bindingResult) {
		if (!bindingResult.hasErrors()) {
			this.publicationService.save(p);
			return "redirect:/bibliographie/";
		} else {
			return "formPublication";
		}
	}
	
	@GetMapping("")
	public String search(Model model, 
			@RequestParam(name="page", defaultValue = "0") int page,
			@RequestParam(name="motCle", defaultValue = "") String keyword) {
		Page<Publication> pagePublication = this.publicationService.findPartial(page, keyword);
		model.addAttribute("listPublications", pagePublication.getContent());
		model.addAttribute("pages", new int[pagePublication.getTotalPages()]);
		model.addAttribute("currentPage", page);
		model.addAttribute("motCle", keyword);
		return "bibliography";
	}
	
	@PutMapping("admin")
	public String update(Model model, @Valid Publication p, BindingResult bindingResult) {
		if (!bindingResult.hasErrors()) {
			this.publicationService.update(p);
			return "redirect:/bibliographie/";
		} else {
			return "formPublication";
		}
	}
	
	@DeleteMapping("admin/{id}")
	public String delete(@PathVariable Long id, 
			@RequestParam(name="motCle", defaultValue = "") String keyword) {
		this.publicationService.deleteById(id);
		return "redirect:/bibliographie?motCle=" + keyword;

	}
	
	/**
	 *  Affiche le formulaire d'ajout d'une publication avec des valeurs par défaut
	 */
	@GetMapping("admin/formPublication")
	public String formPublication(Model model) {			
		model.addAttribute("publication", new Publication());
		return "formPublication";
	}
	
	/**
	 *  Affiche le formulaire de modification d'une publication à partir de son id
	 */
	@GetMapping("admin/{id}")
	public String findById(Model model, 
			@PathVariable Long id) {
		Publication p = this.publicationService.findById(id);
		model.addAttribute("publication", p);
		return "formPublication";
	}
	
}
