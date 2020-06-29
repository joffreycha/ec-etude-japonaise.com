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

import ec.etudejaponaise.models.News;
import ec.etudejaponaise.services.NewService;

@Controller
@CrossOrigin
@RequestMapping("actualites")
public class NewsController {

	@Autowired private NewService newService;
	
	@PostMapping("")
	public News save(@RequestBody News n) {
		return this.newService.save(n);
	}
	
	@GetMapping("")
	public String findAll(Model model, @RequestParam(name="page", defaultValue = "0") int page) {
		Page<News> pageNews = this.newService.findPartial(page);
		model.addAttribute("listNews", pageNews.getContent());
		model.addAttribute("pages", new int[pageNews.getTotalPages()]);
		model.addAttribute("currentPage", page);
		return "news";
	}
	
	@PutMapping("")
	public News update(@RequestBody News n) {
		return this.newService.update(n);
	}
	
	@DeleteMapping("{id}")
	public void delete(@PathVariable Long id) {
			this.newService.deleteById(id);
	}
	
	@GetMapping("{id}")
	public News findById(@PathVariable Long id) {
		return this.newService.findById(id);
	}
	
}
