package ec.etudejaponaise.controllers;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.data.domain.Page;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.CrossOrigin;
import org.springframework.web.bind.annotation.DeleteMapping;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.PutMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RequestParam;

import ec.etudejaponaise.models.Publication;
import ec.etudejaponaise.services.PublicationService;

@Controller
@CrossOrigin
@RequestMapping("bibliographie")
public class PublicationController {

	@Autowired private PublicationService publicationService;
	
	@PostMapping("")
	public Publication save(@RequestBody Publication p) {
		return this.publicationService.save(p);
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
	
	@PutMapping("")
	public Publication update(@RequestBody Publication p) {
		return this.publicationService.update(p);
	}
	
	@DeleteMapping("{id}")
	public String delete(@PathVariable Long id, 
			@RequestParam(name="motCle", defaultValue = "") String keyword) {
		this.publicationService.deleteById(id);
		return "redirect:/bibliographie?motCle=" + keyword;

	}
	
	// Affchage la page de modification d'une publication à partir de son id
	@GetMapping("{id}")
	public String findById(Model model, 
			@PathVariable Long id) {
		System.out.println("id = " + id);
		Publication p = this.publicationService.findById(id);
		System.out.println("p = " + p);
		model.addAttribute("publication", p);
		return "update_publication";
	}
	
}
