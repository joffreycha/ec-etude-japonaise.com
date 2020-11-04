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

import ec.etudejaponaise.models.Stage;
import ec.etudejaponaise.services.StageService;

@Controller
@CrossOrigin
@RequestMapping("stages")
public class StageController {

	@Autowired private StageService stageService;
	
	@PostMapping("admin")
	public Stage save(@RequestBody Stage s) {
		return this.stageService.save(s);
	}
	
	@GetMapping("")
	public String findAll(Model model, @RequestParam(name="page", defaultValue = "0") int page) {
		Page<Stage> pageStages = this.stageService.findPartial(page);
		model.addAttribute("listStages", pageStages.getContent());
		model.addAttribute("pages", new int[pageStages.getTotalPages()]);
		model.addAttribute("currentPage", page);
		return "stages";
	}
	
	@PutMapping("admin")
	public Stage update(@RequestBody Stage s) {
		return this.stageService.update(s);
	}
	
	@DeleteMapping("admin/{id}")
	public void delete(@PathVariable Long id) {
			this.stageService.deleteById(id);
	}
	
	@GetMapping("admin/{id}")
	public Stage findById(@PathVariable Long id) {
		return this.stageService.findById(id);
	}
	
}
